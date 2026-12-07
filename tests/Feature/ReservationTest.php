<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Reservation;
use App\Models\ReservationStatus;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_reservation_updates_availability_and_rejects_duplicate_open_requests(): void
    {
        $this->freezeTime();
        $book = $this->book(5, 2);
        $student = $this->account('Estudiante');
        $other = $this->account('Profesor');
        $this->actingAs($student);

        $this->get(route('books.show', $book))->assertOk()->assertSee('Reservar libro');
        $this->get(route('reservations.create', ['book_id' => $book->id]))->assertOk()->assertSee($book->title);
        $this->post(route('reservations.store'), [
            'book_id' => $book->id,
            'duration_days' => 7,
            'user_id' => $other->id,
            'status' => 'returned',
        ])->assertRedirectToRoute('reservations.index');

        $reservation = Reservation::sole();
        $this->assertTrue($reservation->user->is($student));
        $this->assertSame('estudiante', $reservation->borrower_type);
        $this->assertSame(ReservationStatus::Active, $reservation->status);
        $this->assertSame(7, $reservation->duration_days);
        $this->assertEquals(now()->addHours(48)->timestamp, $reservation->pickup_expires_at->timestamp);
        $this->assertEquals(now()->addDays(7)->timestamp, $reservation->due_at->timestamp);
        $this->assertSame(1, $book->refresh()->available_copies);

        $this->postJson(route('reservations.store'), ['book_id' => $book->id, 'duration_days' => 7])
            ->assertUnprocessable()->assertJsonValidationErrors('book_id');
        $this->assertSame(1, $book->refresh()->available_copies);

        $this->actingAs($other)->post(route('reservations.store'), ['book_id' => $book->id, 'duration_days' => 3])
            ->assertRedirectToRoute('reservations.index');
        $this->assertDatabaseHas('reservations', ['user_id' => $other->id, 'borrower_type' => 'profesor']);
        $this->assertSame(0, $book->refresh()->available_copies);

        $this->actingAs($this->account('Administrador'))
            ->postJson(route('reservations.store'), ['book_id' => $book->id, 'duration_days' => 2])
            ->assertUnprocessable()->assertJsonValidationErrors('book_id');
        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_database_allows_history_but_rejects_an_active_reservation_during_a_loan(): void
    {
        $book = $this->book(3, 2);
        $student = $this->account('Estudiante');
        $attributes = ['book_id' => $book->id, 'user_id' => $student->id];

        Reservation::factory()->create($attributes);
        Reservation::factory()->create($attributes + ['status' => ReservationStatus::Loaned]);
        $this->expectException(UniqueConstraintViolationException::class);
        Reservation::factory()->create($attributes + ['status' => ReservationStatus::Active]);
    }

    public function test_only_authorized_staff_can_lend_and_return_and_stock_is_restored_once(): void
    {
        Storage::fake('signing');
        $this->artisan('loans:keys')->assertSuccessful();
        $this->freezeTime();
        $book = $this->book(6, 3);
        $student = $this->account('Estudiante');
        $reservation = $this->reserve($student, $book, 1);

        $this->actingAs($student)->post(route('reservations.lend', $reservation))->assertForbidden();
        $this->actingAs($student)->post(route('reservations.return', $reservation))->assertForbidden();

        $admin = $this->account('Administrador');
        $this->actingAs($admin)->postJson(route('reservations.return', $reservation))->assertUnprocessable();
        $this->travel(1)->hours();
        $this->actingAs($admin)->post(route('reservations.lend', $reservation))->assertRedirect();
        $reservation->refresh();
        $this->assertSame(ReservationStatus::Loaned, $reservation->status);
        $this->assertNotNull($reservation->loaned_at);
        $this->assertEquals(now()->addDay()->timestamp, $reservation->due_at->timestamp);
        $this->assertSame(2, $book->refresh()->available_copies);

        $this->postJson(route('reservations.lend', $reservation))->assertUnprocessable();
        $this->postJson(route('reservations.cancel', $reservation))->assertUnprocessable();
        $this->actingAs($student)->postJson(route('reservations.store'), ['book_id' => $book->id, 'duration_days' => 1])
            ->assertUnprocessable();
        $this->assertSame(2, $book->refresh()->available_copies);

        $this->travel(2)->days();
        $this->actingAs($admin)->get(route('reservations.manage'))->assertOk()->assertSee('Devolución atrasada');
        $this->artisan('reservations:expire')->assertSuccessful();
        $this->assertSame(ReservationStatus::Loaned, $reservation->refresh()->status);
        $this->assertSame(2, $book->refresh()->available_copies);

        $this->post(route('reservations.return', $reservation))->assertRedirect();
        $this->assertSame(ReservationStatus::Returned, $reservation->refresh()->status);
        $this->assertNotNull($reservation->returned_at);
        $this->postJson(route('reservations.return', $reservation))->assertUnprocessable();
        $this->assertSame(3, $book->refresh()->available_copies);
    }

    public function test_owners_and_managers_can_cancel_and_other_users_cannot(): void
    {
        $book = $this->book(2, 2);
        $student = $this->account('Estudiante');
        $professor = $this->account('Profesor');
        $reservation = $this->reserve($student, $book);
        $this->actingAs($professor)->post(route('reservations.cancel', $reservation))->assertForbidden();
        $this->actingAs($student)->post(route('reservations.cancel', $reservation))->assertRedirect();
        $this->assertSame(ReservationStatus::Cancelled, $reservation->refresh()->status);
        $this->assertNotNull($reservation->cancelled_at);
        $this->postJson(route('reservations.cancel', $reservation))->assertUnprocessable();
        $this->assertSame(2, $book->refresh()->available_copies);

        $next = $this->reserve($student, $book);
        $this->actingAs($this->account('Administrador'))->post(route('reservations.cancel', $next))->assertRedirect();
        $this->assertSame(2, $book->refresh()->available_copies);
    }

    public function test_expiration_releases_only_uncollected_reservations_even_after_a_retry(): void
    {
        $this->freezeTime();
        $book = $this->book(4, 1);
        $student = $this->account('Estudiante');
        $reservation = $this->reserve($student, $book);
        $this->travel(48)->hours();

        $this->actingAs($this->account('Administrador'))->postJson(route('reservations.lend', $reservation))
            ->assertUnprocessable();
        $this->artisan('reservations:expire')->assertSuccessful();
        $this->assertSame(ReservationStatus::Expired, $reservation->refresh()->status);
        $this->assertNotNull($reservation->expired_at);
        $this->artisan('reservations:expire')->assertSuccessful();
        $this->assertSame(1, $book->refresh()->available_copies);

        $next = $this->reserve($student, $book);
        $this->travel(49)->hours();
        $latest = $this->reserve($student, $book);
        $this->assertSame(ReservationStatus::Expired, $next->refresh()->status);
        $this->assertSame(ReservationStatus::Active, $latest->status);
        $this->assertSame(0, $book->refresh()->available_copies);
    }

    public function test_listings_and_permissions_are_scoped_and_invalid_input_is_rejected(): void
    {
        $this->get(route('reservations.index'))->assertRedirectToRoute('login');
        $noAccess = $this->account('Lector');
        $this->actingAs($noAccess)->get(route('reservations.index'))->assertForbidden();
        $this->postJson(route('reservations.store'))->assertForbidden();

        $student = $this->account('Estudiante');
        $admin = $this->account('Administrador');
        $mine = $this->book(1, 1);
        $theirs = $this->book(1, 1);
        $this->reserve($student, $mine);
        $this->reserve($admin, $theirs);
        $this->assertDatabaseHas('reservations', ['user_id' => $admin->id, 'borrower_type' => 'administrativo']);

        $this->actingAs($student)->get(route('reservations.index'))
            ->assertOk()->assertSee($mine->title)->assertDontSee($theirs->title);
        $this->get(route('reservations.manage'))->assertForbidden();
        $this->postJson(route('reservations.store'), ['book_id' => 99999, 'duration_days' => 31])
            ->assertUnprocessable()->assertJsonValidationErrors(['book_id', 'duration_days']);

        $this->actingAs($admin)->get(route('reservations.manage', ['status' => 'active']))
            ->assertOk()->assertSee($mine->title)->assertSee($theirs->title);
        $this->get(route('reservations.manage', ['status' => 'returned']))
            ->assertOk()->assertDontSee($mine->title);
    }

    public function test_inventory_edits_preserve_legacy_stock_and_reservations_and_protect_history(): void
    {
        $book = $this->book(5, 2);
        $user = $this->account('Estudiante');
        $reservation = $this->reserve($user, $book);
        $this->actingAs($this->account('Administrador'));

        $this->delete(route('books.destroy', $book))->assertRedirect()->assertSessionHas('error');
        $data = ['title' => $book->title, 'author' => $book->author, 'cost' => 0, 'category_id' => $book->category_id];
        $this->put(route('books.update', $book), $data + ['total_copies' => 3])
            ->assertRedirect()->assertSessionHasErrors('total_copies');
        $this->assertSame(1, $book->refresh()->available_copies);
        $this->put(route('books.update', $book), $data + ['total_copies' => 6])->assertRedirect();
        $this->assertSame(2, $book->refresh()->available_copies);
        $this->post(route('reservations.cancel', $reservation))->assertRedirect();
        $this->assertSame(3, $book->refresh()->available_copies);

        $this->delete(route('users.destroy', $user))->assertRedirect()->assertSessionHas('error');
        $this->assertModelExists($user);
    }

    private function account(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->firstOrFail());

        return $user;
    }

    private function reserve(User $user, Book $book, int $days = 7): Reservation
    {
        $this->actingAs($user)->post(route('reservations.store'), ['book_id' => $book->id, 'duration_days' => $days])
            ->assertRedirectToRoute('reservations.index');

        return $user->reservations()->latest('id')->firstOrFail();
    }

    private function book(int $total, int $available): Book
    {
        return Book::create([
            'title' => fake()->unique()->sentence(3),
            'author' => 'Autor de prueba',
            'category_id' => Category::firstOrCreate(['name' => 'Circulación'])->id,
            'cost' => 0,
            'total_copies' => $total,
            'available_copies' => $available,
        ]);
    }
}
