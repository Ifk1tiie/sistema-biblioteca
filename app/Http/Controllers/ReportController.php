<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    // Muestra el reporte de reservas y las estadísticas generales del sistema.
    public function index(Request $request)
    {
        // Obtiene las fechas seleccionadas o utiliza el primer y último día del mes actual.
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now()->endOfMonth();

        // Verifica que la fecha inicial no sea posterior a la fecha final.
        abort_if($from->gt($to), 422, 'La fecha inicial no puede ser posterior a la fecha final.');

        // Obtiene las reservas dentro del rango de fechas, incluyendo los datos del estudiante y del libro.
        $reservations = Reservation::with(['student', 'book'])
            ->whereBetween('reservation_date', [$from->toDateString(), $to->toDateString()])
            ->latest('reservation_date')->get();

        // Obtiene los diez estudiantes con mayor cantidad de reservas durante el período seleccionado.
        $byStudent = Reservation::selectRaw('student_id, COUNT(*) as total')
            ->with('student')->whereBetween('reservation_date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('student_id')->orderByDesc('total')->take(10)->get();

        // Envía a la vista los datos del período, las reservas y las estadísticas generales.
        return view('reports.index', [
            'from' => $from->toDateString(), 'to' => $to->toDateString(),
            'reservations' => $reservations, 'byStudent' => $byStudent,
            'studentsCount' => Student::count(), 'teachersCount' => Teacher::count(),
            'booksCount' => Book::count(), 'reservationCount' => $reservations->count(),
            'activeCount' => $reservations->whereIn('status', ['aprobada', 'activa'])->count(),
            'returnedCount' => $reservations->where('status', 'devuelta')->count(),
        ]);
    }

    // Genera y descarga un archivo Excel con las reservas del período seleccionado.
    public function export(Request $request): StreamedResponse
    {
        // Obtiene las fechas indicadas o establece el mes actual como período predeterminado.
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now()->endOfMonth();

        // Comprueba que el rango de fechas sea válido.
        abort_if($from->gt($to), 422, 'Rango de fechas inválido.');

        // Recupera las reservas del período junto con la información de estudiantes y libros.
        $rows = Reservation::with(['student', 'book'])
            ->whereBetween('reservation_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('reservation_date')->get();

        // Crea un nuevo documento de Excel y obtiene su hoja activa.
        $sheet = new Spreadsheet();
        $page = $sheet->getActiveSheet();

        // Agrega los encabezados de las columnas del reporte.
        $page->fromArray(['Fecha', 'CIP', 'Estudiante', 'Libro', 'Devolución prevista', 'Estado'], null, 'A1');

        // Establece la primera fila disponible para registrar los datos.
        $line = 2;

        // Recorre las reservas y agrega sus datos correspondientes a cada fila del Excel.
        foreach ($rows as $item) {
            $page->fromArray([
                $item->reservation_date->format('Y-m-d'), $item->student->cip,
                $item->student->full_name, $item->book->title,
                $item->return_date->format('Y-m-d'), $item->status,
            ], null, 'A'.$line++);
        }

        // Ajusta automáticamente el ancho de las columnas para mostrar su contenido.
        foreach (range('A', 'F') as $column) $page->getColumnDimension($column)->setAutoSize(true);

        // Genera el archivo Excel y lo envía al navegador para su descarga.
        return response()->streamDownload(function () use ($sheet) {
            (new Xlsx($sheet))->save('php://output');
        }, 'reporte_reservas_'.now()->format('Ymd_His').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}