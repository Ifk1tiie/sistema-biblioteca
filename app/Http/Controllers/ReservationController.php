<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Book;
use App\Models\Reservation;
use App\Models\ReservationStatus;
use App\Services\LoanSignatureService;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservations) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Reservation::class);

        return $this->listing($request, false);
    }

    public function manage(Request $request): View
    {
        Gate::authorize('manage', Reservation::class);

        return $this->listing($request, true);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Reservation::class);
        $filters = $request->validate(['book_id' => ['nullable', 'integer']]);

        return view('reservations.create', [
            'books' => Book::where('available_copies', '>', 0)->orderBy('title')->get(),
            'selectedBook' => $filters['book_id'] ?? null,
            'pickupHours' => ReservationService::PICKUP_HOURS,
            'maxDays' => StoreReservationRequest::MAX_DAYS,
        ]);
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->reservations->reserve($request->user(), (int) $data['book_id'], (int) $data['duration_days']);

        return redirect()->route('reservations.index')->with('success', 'Reserva registrada. Consulta el plazo de retiro.');
    }

    public function lend(Reservation $reservation): RedirectResponse
    {
        Gate::authorize('manage', Reservation::class);
        $this->reservations->lend($reservation);

        return back()->with('success', 'Préstamo registrado.');
    }

    public function returnBook(Reservation $reservation): RedirectResponse
    {
        Gate::authorize('manage', Reservation::class);
        $this->reservations->returnBook($reservation);

        return back()->with('success', 'Devolución registrada.');
    }

    public function signature(Reservation $reservation, LoanSignatureService $signatures): View
    {
        Gate::authorize('manage', Reservation::class);
        abort_if($reservation->loaned_at === null, 404);

        $signature = $reservation->signature()->first();
        $result = 'Este préstamo aún no tiene firma.';

        if ($signature !== null) {
            try {
                $result = $signatures->verify($reservation, $signature) ? 'Firma válida.' : 'Firma no válida.';
            } catch (Throwable $exception) {
                report($exception);
                $result = 'No se pudo verificar la firma del préstamo.';
            }
        }

        return view('reservations.signature', compact('reservation', 'signature', 'result'));
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        Gate::authorize('view', $reservation);
        $this->reservations->cancel($reservation);

        return back()->with('success', 'Reserva cancelada.');
    }

    private function listing(Request $request, bool $management): View
    {
        $filters = $request->validate(['status' => ['nullable', Rule::enum(ReservationStatus::class)]]);
        $status = $filters['status'] ?? null;
        $query = Reservation::with('book');

        if ($management) {
            $query->with('user');
        } else {
            $query->whereBelongsTo($request->user());
        }

        if ($status !== null) {
            $query->where('status', $status);
        }

        return view('reservations.index', [
            'reservations' => $query->latest('reserved_at')->orderByDesc('id')->paginate(15)->withQueryString(),
            'management' => $management,
            'status' => $status,
            'statuses' => ReservationStatus::cases(),
            'canReserve' => $request->user()->can('create', Reservation::class),
        ]);
    }
}
