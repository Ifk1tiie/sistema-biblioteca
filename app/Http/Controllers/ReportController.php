<?php

namespace App\\Http\\Controllers;

use App\\Models\\Book;
use App\\Models\\Reservation;
use App\\Models\\Student;
use App\\Models\\Teacher;
use Illuminate\\Http\\Request;
use PhpOffice\\PhpSpreadsheet\\Spreadsheet;
use PhpOffice\\PhpSpreadsheet\\Writer\\Xlsx;
use Symfony\\Component\\HttpFoundation\\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now()->endOfMonth();
        abort_if($from->gt($to), 422, 'La fecha inicial no puede ser posterior a la fecha final.');

        $reservations = Reservation::with(['student', 'book'])
            ->whereBetween('reservation_date', [$from->toDateString(), $to->toDateString()])
            ->latest('reservation_date')->get();

        $byStudent = Reservation::selectRaw('student_id, COUNT(*) as total')
            ->with('student')->whereBetween('reservation_date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('student_id')->orderByDesc('total')->take(10)->get();

        return view('reports.index', [
            'from' => $from->toDateString(), 'to' => $to->toDateString(),
            'reservations' => $reservations, 'byStudent' => $byStudent,
            'studentsCount' => Student::count(), 'teachersCount' => Teacher::count(),
            'booksCount' => Book::count(), 'reservationCount' => $reservations->count(),
            'activeCount' => $reservations->whereIn('status', ['aprobada', 'activa'])->count(),
            'returnedCount' => $reservations->where('status', 'devuelta')->count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now()->endOfMonth();
        abort_if($from->gt($to), 422, 'Rango de fechas inválido.');
        $rows = Reservation::with(['student', 'book'])
            ->whereBetween('reservation_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('reservation_date')->get();

        $sheet = new Spreadsheet();
        $page = $sheet->getActiveSheet();
        $page->fromArray(['Fecha', 'CIP', 'Estudiante', 'Libro', 'Devolución prevista', 'Estado'], null, 'A1');
        $line = 2;
        foreach ($rows as $item) {
            $page->fromArray([
                $item->reservation_date->format('Y-m-d'), $item->student->cip,
                $item->student->full_name, $item->book->title,
                $item->return_date->format('Y-m-d'), $item->status,
            ], null, 'A'.$line++);
        }
        foreach (range('A', 'F') as $column) $page->getColumnDimension($column)->setAutoSize(true);

        return response()->streamDownload(function () use ($sheet) {
            (new Xlsx($sheet))->save('php://output');
        }, 'reporte_reservas_'.now()->format('Ymd_His').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
