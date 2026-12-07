<?php

namespace App\Services;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookExportService
{
    public function download(Collection $books, string $filename = 'libros.xlsx'): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Libros');

        $headers = [
            'A1' => 'Título',
            'B1' => 'Autor',
            'C1' => 'Categoría',
            'D1' => 'Costo',
            'E1' => 'Disponibilidad',
            'F1' => 'Disponibles / Total',
        ];

        foreach ($headers as $cell => $label) {
            $sheet->setCellValue($cell, $label);
        }

        // Estilo del encabezado
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E3A8A'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(24);

        $row = 2;
        foreach ($books as $book) {
            $available = (int) ($book->available_copies ?? 0);
            $total = (int) ($book->total_copies ?? 0);
            $statusText = $available > 0 ? 'Disponible' : 'No disponible';

            $sheet->setCellValueExplicit("A{$row}", (string) $book->title, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("B{$row}", (string) $book->author, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("C{$row}", (string) ($book->category->name ?? 'Sin categoría'), DataType::TYPE_STRING);
            $sheet->setCellValue("D{$row}", (float) ($book->cost ?? 0));
            $sheet->setCellValue("E{$row}", $statusText);
            $sheet->setCellValue("F{$row}", "{$available} / {$total}");

            $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $row++;
        }

        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
