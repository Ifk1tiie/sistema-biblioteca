<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookRequestSubmission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_student_requests_unavailable_book_and_professor_requests_an_external_title(): void
    {
        $student = $this->account('Estudiante');
        $professor = $this->account('Profesor');
        $book = Book::where('available_copies', 0)->firstOrFail();

        $this->actingAs($student)->get(route('books.show', $book))->assertOk()->assertSee('Solicitar libro');
        $this->get(route('book-submissions.create', ['book_id' => $book->id]))->assertOk()->assertSee($book->title);
        $this->post(route('book-submissions.store'), [
            'book_id' => $book->id, 'user_id' => $professor->id, 'title' => 'Ignorar este título',
            'status' => 'approved', 'reason' => 'Preparar un trabajo',
        ])->assertRedirectToRoute('book-submissions.index');

        $this->assertDatabaseHas('book_request_submissions', [
            'user_id' => $student->id, 'book_id' => $book->id, 'title' => $book->title,
            'author' => $book->author, 'reason' => 'Preparar un trabajo', 'status' => 'pending',
        ]);

        $this->actingAs($professor)->post(route('book-submissions.store'), [
            'title' => 'Didáctica abierta', 'author' => 'Ana Díaz', 'reason' => 'Preparar clases',
        ])->assertRedirectToRoute('book-submissions.index');

        $this->assertDatabaseHas('book_request_submissions', [
            'user_id' => $professor->id, 'book_id' => null, 'title' => 'Didáctica abierta', 'author' => 'Ana Díaz',
        ]);
        $this->get(route('book-submissions.index'))->assertOk()->assertSee('Didáctica abierta')->assertDontSee('Preparar un trabajo');
        $this->assertSame(0, $book->refresh()->available_copies);
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_available_books_cannot_be_requested_by_id_or_as_external_titles(): void
    {
        $book = Book::where('available_copies', '>', 0)->firstOrFail();
        $this->actingAs($this->account('Estudiante'));
        $this->postJson(route('book-submissions.store'), ['book_id' => $book->id, 'reason' => 'Motivo'])
            ->assertUnprocessable()->assertJsonValidationErrors('book_id');
        $this->postJson(route('book-submissions.store'), [
            'title' => $book->title, 'author' => $book->author, 'reason' => 'Motivo',
        ])->assertUnprocessable()->assertJsonValidationErrors('book_id');
        $this->postJson(route('book-submissions.store'), ['title' => 'Sin datos'])
            ->assertUnprocessable()->assertJsonValidationErrors(['author', 'reason']);
        $this->assertDatabaseCount('book_request_submissions', 0);
    }

    public function test_administrator_can_approve_and_reject_pending_requests_once(): void
    {
        $student = $this->account('Estudiante');
        $first = $student->bookSubmissions()->create(['title' => 'Primer título', 'author' => 'Ana Ruiz', 'reason' => 'Consulta']);
        $second = $student->bookSubmissions()->create(['title' => 'Segundo título', 'author' => 'Ana Ruiz', 'reason' => 'Consulta']);
        $this->actingAs($student)->get(route('book-submissions.manage'))->assertForbidden();
        $this->patchJson(route('book-submissions.review', $first), ['status' => 'approved'])->assertForbidden();

        $admin = $this->account('Administrador');
        $this->actingAs($admin)->get(route('book-submissions.manage'))->assertOk()->assertSee('Primer título')->assertSee('Segundo título');
        $this->patch(route('book-submissions.review', $first), ['status' => 'approved'])->assertRedirectToRoute('book-submissions.manage');
        $this->patch(route('book-submissions.review', $second), ['status' => 'rejected'])->assertRedirectToRoute('book-submissions.manage');
        $this->assertSame('approved', $first->refresh()->status);
        $this->assertSame($admin->id, $first->reviewed_by);
        $this->assertNotNull($first->reviewed_at);
        $this->assertSame('rejected', $second->refresh()->status);
        $this->patchJson(route('book-submissions.review', $first), ['status' => 'rejected'])->assertUnprocessable();
        $this->get(route('book-submissions.manage', ['status' => 'approved']))->assertOk()
            ->assertSee('Primer título')->assertDontSee('Segundo título');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_guest_and_reader_cannot_submit_book_requests(): void
    {
        $this->get(route('book-submissions.index'))->assertRedirectToRoute('login');
        $this->actingAs($this->account('Lector'))->get(route('book-submissions.create'))->assertForbidden();
        $this->postJson(route('book-submissions.store'))->assertForbidden();
        $this->assertSame(0, BookRequestSubmission::count());
    }

    private function account(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->firstOrFail());

        return $user;
    }
}
