<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\InterlibraryLoan;
use App\Models\Reservation;
use App\Models\ReservationStatus;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Tests\TestCase;

class LibraryModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_reservation_report_filters_rows_and_exports_the_same_records_as_safe_excel_text(): void
    {
        $included = Reservation::factory()->create([
            'borrower_type' => 'profesor',
            'reserved_at' => '2026-12-03 04:59:59',
            'duration_days' => 7,
            'status' => ReservationStatus::Returned,
        ]);
        $included->book->update(['title' => '=1+1']);
        $other = Reservation::factory()->create();
        $base = [
            'book_id' => $included->book_id,
            'user_id' => $included->user_id,
            'borrower_type' => 'profesor',
            'duration_days' => 7,
            'reserved_at' => '2026-12-02 05:00:00',
            'status' => ReservationStatus::Returned,
        ];
        foreach ([
            ['book_id' => $other->book_id],
            ['user_id' => $other->user_id],
            ['borrower_type' => 'estudiante'],
            ['duration_days' => 8],
            ['status' => ReservationStatus::Cancelled],
            ['reserved_at' => '2026-12-03 05:00:00'],
            ['reserved_at' => '2026-12-02 04:59:59'],
        ] as $change) {
            Reservation::factory()->create($change + $base);
        }
        $filters = ['from' => '2026-12-02', 'to' => '2026-12-02'] + collect($base)
            ->only(['book_id', 'user_id', 'borrower_type', 'duration_days'])->all() + ['status' => 'returned'];

        $this->actingAs($this->administrator());
        $this->get(route('reports.reservations', $filters))->assertOk()
            ->assertViewHas('reservations', fn ($rows) => $rows->total() === 1 && $rows->first()->is($included));

        $response = $this->get(route('reports.reservations.export', $filters))->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertDownload();
        $file = tempnam(sys_get_temp_dir(), 'library-report-');

        try {
            file_put_contents($file, $response->streamedContent());
            $spreadsheet = (new Xlsx)->load($file);
            $sheet = $spreadsheet->getActiveSheet();
            $this->assertSame(2, $sheet->getHighestDataRow());
            $this->assertSame($included->id, (int) $sheet->getCell('A2')->getValue());
            $this->assertSame('=1+1', $sheet->getCell('B2')->getValue());
            $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('B2')->getDataType());
            $spreadsheet->disconnectWorksheets();
        } finally {
            unlink($file);
        }

        $this->getJson(route('reports.reservations', ['from' => '2026-12-03', 'to' => '2026-12-01']))
            ->assertUnprocessable()->assertJsonValidationErrors('to');
        $this->get(route('reports.reservations', ['to' => '2026-12-02']))->assertOk();
    }

    public function test_statistics_count_actual_deliveries_by_book_group_and_loan_date(): void
    {
        $book = Book::firstOrFail();
        $other = Book::whereKeyNot($book->id)->firstOrFail();
        $received = ['status' => ReservationStatus::Returned, 'reserved_at' => '2026-11-30 10:00:00'];
        foreach ([
            ['estudiante', $book, '2026-12-02 06:00:00'],
            ['estudiante', $book, '2026-12-02 09:00:00'],
            ['estudiante', $other, '2026-12-02 07:00:00'],
            ['profesor', $other, '2026-12-02 08:00:00'],
            ['profesor', $book, '2026-12-02 04:59:59'],
            ['administrativo', $book, '2026-12-02 08:00:00'],
        ] as [$type, $title, $loanedAt]) {
            Reservation::factory()->create(['borrower_type' => $type, 'book_id' => $title->id] + $received)
                ->forceFill(['loaned_at' => $loanedAt])->save();
        }
        Reservation::factory()->create(['status' => ReservationStatus::Active, 'book_id' => $book->id, 'reserved_at' => '2026-12-02 08:00:00']);

        $this->actingAs($this->administrator())
            ->get(route('reports.statistics', ['from' => '2026-12-02', 'to' => '2026-12-02']))
            ->assertOk()
            ->assertViewHas('rankings', fn ($rankings) => $rankings['Estudiantes']->pluck('book_id')->all() === [$book->id, $other->id]
                && (int) $rankings['Estudiantes']->first()->loan_count === 2
                && $rankings['Docentes']->pluck('book_id')->all() === [$other->id]
                && (int) $rankings['Docentes']->first()->loan_count === 1
            );
    }

    public function test_interlibrary_registration_editing_and_status_transitions_preserve_catalog_stock(): void
    {
        $this->travelTo(Carbon::parse('2026-12-06 12:00:00', 'America/Panama'));
        $initialStock = Book::orderBy('id')->pluck('available_copies', 'id')->all();
        $payload = [
            'book_title' => 'Historia regional',
            'institution' => 'Biblioteca Central',
            'requester_name' => 'Ana Ruiz',
            'requester_email' => 'ana@example.test',
            'direction' => 'incoming',
            'requested_on' => '2026-01-01',
            'due_on' => '2027-01-02',
        ];

        $this->actingAs($this->administrator());
        $this->get(route('interlibrary.create'))->assertOk();
        $this->postJson(route('interlibrary.store'), ['due_on' => '2025-01-01'] + $payload)
            ->assertUnprocessable()->assertJsonValidationErrors('due_on');

        $this->post(route('interlibrary.store'), ['status' => 'returned'] + $payload)->assertRedirect();
        $loan = InterlibraryLoan::sole();
        $this->assertSame('pending', $loan->status);
        $this->get(route('interlibrary.index', ['status' => 'pending']))->assertOk()->assertSee('Biblioteca Central');
        $this->get(route('interlibrary.show', $loan))->assertOk()->assertSee('Ana Ruiz');
        $this->get(route('interlibrary.edit', $loan))->assertOk();
        $this->put(route('interlibrary.update', $loan), ['institution' => 'Biblioteca Metropolitana'] + $payload)->assertRedirect();
        $this->assertSame('Biblioteca Metropolitana', $loan->refresh()->institution);

        $this->patchJson(route('interlibrary.status', $loan), ['status' => 'returned'])->assertUnprocessable();
        $this->patch(route('interlibrary.status', $loan), ['status' => 'loaned'])->assertRedirect();
        $this->assertSame('loaned', $loan->refresh()->status);
        $this->assertNotNull($loan->loaned_on);
        $this->patchJson(route('interlibrary.status', $loan), ['status' => 'cancelled'])->assertUnprocessable();
        $this->patch(route('interlibrary.status', $loan), ['status' => 'returned'])->assertRedirect();
        $this->assertSame('returned', $loan->refresh()->status);
        $this->assertNotNull($loan->returned_on);
        $this->patchJson(route('interlibrary.status', $loan), ['status' => 'returned'])->assertUnprocessable();

        $this->post(route('interlibrary.store'), ['direction' => 'outgoing'] + $payload)->assertRedirect();
        $outgoing = InterlibraryLoan::where('direction', 'outgoing')->sole();
        $this->patch(route('interlibrary.status', $outgoing), ['status' => 'cancelled'])->assertRedirect();
        $this->assertNotNull($outgoing->refresh()->cancelled_on);
        $this->assertSame($initialStock, Book::orderBy('id')->pluck('available_copies', 'id')->all());
    }

    public function test_regular_users_cannot_read_reports_or_manage_interlibrary_loans(): void
    {
        $student = User::factory()->create();
        $student->roles()->attach(Role::where('name', 'Estudiante')->firstOrFail());
        $this->get(route('reports.statistics'))->assertRedirectToRoute('login');
        $this->actingAs($student)->get(route('reports.statistics'))->assertForbidden();
        $this->get(route('reports.reservations'))->assertForbidden();
        $this->get(route('reports.reservations.export'))->assertForbidden();
        $this->get(route('interlibrary.index'))->assertForbidden();
        $this->postJson(route('interlibrary.store'))->assertForbidden();
    }

    private function administrator(): User
    {
        return User::where('email', 'admin@biblioteca.local')->firstOrFail();
    }
}
