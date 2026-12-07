<?php

namespace Tests\Feature;

use App\Contracts\PasswordHasher;
use App\Models\Book;
use App\Models\Category;
use App\Models\Reservation;
use App\Models\ReservationStatus;
use App\Models\User;
use App\Services\ApplicationDatabase;
use App\Services\LoanSignatureService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Tests\TestCase;

class FinalReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_limits_failures_and_accepts_the_correct_password_after_the_window(): void
    {
        $password = Str::random(24);
        $user = User::factory()->create(['password' => $password]);
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(app(PasswordHasher::class)->verify($password, $user->password));

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('login.store'), [
                'email' => strtoupper($user->email),
                'password' => 'credencial-invalida',
            ])->assertUnprocessable();
        }

        $this->postJson(route('login.store'), ['email' => $user->email, 'password' => $password])->assertTooManyRequests();
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post(route('login.store'), ['email' => $user->email, 'password' => $password])->assertRedirectToRoute('dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_uses_the_hashing_contract_and_existing_sqlite_connection(): void
    {
        $password = Str::random(24);
        $this->post(route('register.store'), [
            'name' => 'Lector de prueba',
            'email' => 'lector-prueba@example.org',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertRedirectToRoute('books.index');

        $user = User::where('email', 'lector-prueba@example.org')->firstOrFail();
        $this->assertTrue(app(PasswordHasher::class)->verify($password, $user->password));
        $this->assertTrue($user->hasPermission('ver_libros'));
        $this->assertInstanceOf(SQLiteConnection::class, app(ApplicationDatabase::class)->connection());
        $this->assertSame(DB::connection(), app(ApplicationDatabase::class)->connection());
    }

    public function test_lending_signs_the_real_record_and_verification_detects_changes(): void
    {
        Storage::fake('signing');
        $this->seed(DatabaseSeeder::class);
        $book = Book::where('available_copies', '>', 0)->firstOrFail();
        $administrator = $this->administrator();
        $this->actingAs($administrator)->post(route('reservations.store'), [
            'book_id' => $book->id, 'duration_days' => 7,
        ])->assertRedirectToRoute('reservations.index');
        $loan = Reservation::sole();

        $this->postJson(route('reservations.lend', $loan))->assertUnprocessable()->assertJsonValidationErrors('status');
        $this->assertSame(ReservationStatus::Active, $loan->refresh()->status);
        $this->assertNull($loan->signature()->first());

        $this->artisan('loans:keys')->assertSuccessful();
        $keyFile = Storage::disk('signing')->get('loan-key.json');
        $this->assertStringNotContainsString('BEGIN PRIVATE KEY', $keyFile);
        $this->artisan('loans:keys')->assertSuccessful();
        $this->assertSame($keyFile, Storage::disk('signing')->get('loan-key.json'));

        $this->post(route('reservations.lend', $loan))->assertRedirect();
        $signature = $loan->signature()->firstOrFail();
        $this->assertSame('RSA-SHA256', $signature->algorithm);
        $this->artisan('loans:signature', ['id' => $loan->id])->assertSuccessful();
        $this->get(route('reservations.signature', $loan))->assertOk()->assertSee('Firma válida.');
        $this->actingAs(User::factory()->create())->get(route('reservations.signature', $loan))->assertForbidden();
        $this->actingAs($administrator)->post(route('reservations.return', $loan))->assertRedirect();
        $this->assertTrue(app(LoanSignatureService::class)->verify($loan->refresh(), $signature));

        $loan->update(['duration_days' => 8]);
        $this->get(route('reservations.signature', $loan))->assertOk()->assertSee('Firma no válida.');
        $this->artisan('loans:signature', ['id' => $loan->id])->assertFailed();
    }

    public function test_book_upload_persists_routes_generates_thumbnail_and_serves_escaped_book_details(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $title = '<script>portada()</script>';

        $this->actingAs($this->administrator())->post(route('books.store'), [
            'title' => $title,
            'author' => 'Autor de prueba',
            'category_id' => Category::firstOrFail()->id,
            'cost' => 10,
            'total_copies' => 1,
            'image' => UploadedFile::fake()->image('portada.png', 800, 600),
        ])->assertRedirectToRoute('books.index');

        $book = Book::where('title', $title)->firstOrFail();
        $this->assertNotEmpty($book->image_path);
        $this->assertNotEmpty($book->thumbnail_path);
        $disk = Storage::disk('public');
        $disk->assertExists([$book->image_path, $book->thumbnail_path]);
        $this->assertSame([800, 600], array_slice(getimagesizefromstring($disk->get($book->image_path)), 0, 2));
        $this->assertSame([300, 225], array_slice(getimagesizefromstring($disk->get($book->thumbnail_path)), 0, 2));
        $this->get(route('books.show', $book))->assertOk()->assertSee($title)->assertDontSee($title, false)
            ->assertSee(asset('storage/'.$book->image_path), false);
    }

    public function test_catalog_export_stores_formula_like_metadata_as_text(): void
    {
        $this->seed(DatabaseSeeder::class);
        $book = Book::firstOrFail();
        $book->update(['title' => '=1+1', 'author' => '=2+2']);
        $book->category->update(['name' => '=3+3']);
        $response = $this->actingAs($this->administrator())
            ->get(route('books.export', ['q' => '=1+1', 'field' => 'titulo']))->assertOk()->assertDownload();
        $file = tempnam(sys_get_temp_dir(), 'catalog-export-');

        try {
            file_put_contents($file, $response->streamedContent());
            $workbook = (new Xlsx)->load($file);
            foreach (['A2' => '=1+1', 'B2' => '=2+2', 'C2' => '=3+3'] as $cell => $value) {
                $actual = $workbook->getActiveSheet()->getCell($cell);
                $this->assertSame($value, $actual->getValue());
                $this->assertSame(DataType::TYPE_STRING, $actual->getDataType());
            }
            $workbook->disconnectWorksheets();
        } finally {
            unlink($file);
        }
    }

    private function administrator(): User
    {
        return User::where('email', 'admin@biblioteca.local')->firstOrFail();
    }
}
