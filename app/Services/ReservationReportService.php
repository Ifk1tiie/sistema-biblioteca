<?php

namespace App\Services;

use App\Http\Requests\LoanPeriodRequest;
use App\Http\Requests\ReservationReportRequest;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Builder;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReservationReportService
{
    public function query(ReservationReportRequest $request): Builder
    {
        $query = $request->filterPeriod(Reservation::with(['book', 'user']), 'reserved_at');

        foreach ($request->safe()->only(['book_id', 'duration_days', 'user_id', 'borrower_type', 'status']) as $column => $value) {
            if ($value !== null) {
                $query->where($column, $value);
            }
        }

        return $query->latest('reserved_at')->orderByDesc('id');
    }

    public function download(Builder $query): StreamedResponse
    {
        return response()->streamDownload(function () use ($query): void {
            $spreadsheet = new Spreadsheet;
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Reservas');
            $sheet->fromArray(['ID', 'Libro', 'Autor', 'Usuario', 'Correo', 'Tipo de usuario', 'Estado', 'Días',
                'Reserva (Panamá)', 'Retiro hasta', 'Devolución prevista', 'Entrega', 'Devolución real', 'Cancelación', 'Vencimiento']);
            $sheet->getStyle('A1:O1')->getFont()->setBold(true);
            $sheet->freezePane('A2');
            foreach (range('A', 'O') as $column) {
                $sheet->getColumnDimension($column)->setWidth(23);
            }
            $sheet->getColumnDimension('B')->setWidth(42);
            $formatDate = fn ($date) => $date?->timezone(LoanPeriodRequest::TIMEZONE)->format('Y-m-d H:i') ?? '';

            try {
                $row = 2;
                foreach ($query->lazy(250) as $reservation) {
                    $sheet->setCellValue('A'.$row, $reservation->id);
                    $sheet->setCellValue('H'.$row, $reservation->duration_days);
                    foreach ([
                        2 => $reservation->book->title,
                        3 => $reservation->book->author,
                        4 => $reservation->user->name,
                        5 => $reservation->user->email,
                        6 => ReservationReportRequest::BORROWER_TYPES[$reservation->borrower_type] ?? $reservation->borrower_type,
                        7 => $reservation->status->label(),
                        9 => $formatDate($reservation->reserved_at),
                        10 => $formatDate($reservation->pickup_expires_at),
                        11 => $formatDate($reservation->due_at),
                        12 => $formatDate($reservation->loaned_at),
                        13 => $formatDate($reservation->returned_at),
                        14 => $formatDate($reservation->cancelled_at),
                        15 => $formatDate($reservation->expired_at),
                    ] as $column => $value) {
                        $sheet->setCellValueExplicit(Coordinate::stringFromColumnIndex($column).$row, $value, DataType::TYPE_STRING);
                    }
                    $row++;
                }

                (new Xlsx($spreadsheet))->save('php://output');
            } finally {
                $spreadsheet->disconnectWorksheets();
            }
        }, 'reporte-reservas-'.now()->format('Ymd-His').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
