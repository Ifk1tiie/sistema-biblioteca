<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoanPeriodRequest;
use App\Http\Requests\ReservationReportRequest;
use App\Models\Book;
use App\Models\Reservation;
use App\Models\ReservationStatus;
use App\Models\User;
use App\Services\ReservationReportService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LibraryReportController extends Controller
{
    public function reservations(ReservationReportRequest $request, ReservationReportService $reports): View
    {
        return view('reports.reservations', [
            'reservations' => $reports->query($request)->paginate(20)->appends($request->validated()),
            'filters' => $request->validated(),
            'books' => Book::withTrashed()->orderBy('title')->get(['id', 'title']),
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
            'borrowerTypes' => ReservationReportRequest::BORROWER_TYPES,
            'statuses' => ReservationStatus::cases(),
        ]);
    }

    public function export(ReservationReportRequest $request, ReservationReportService $reports): StreamedResponse
    {
        return $reports->download($reports->query($request));
    }

    public function statistics(LoanPeriodRequest $request): View
    {
        $query = $request->filterPeriod(
            Reservation::query()->whereNotNull('loaned_at')->whereIn('status', [ReservationStatus::Loaned->value, ReservationStatus::Returned->value]),
            'loaned_at',
        );
        $rankings = [];
        foreach (['estudiante' => 'Estudiantes', 'profesor' => 'Docentes'] as $type => $label) {
            $rankings[$label] = (clone $query)->with('book')
                ->where('borrower_type', $type)
                ->select('book_id')->selectRaw('COUNT(*) AS loan_count')
                ->groupBy('book_id')->orderByDesc('loan_count')->orderBy('book_id')
                ->limit(20)->get();
        }

        return view('reports.statistics', ['rankings' => $rankings, 'filters' => $request->validated()]);
    }
}
