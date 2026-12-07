<?php

namespace App\Services;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

// Servicio encargado de generar y descargar archivos Excel con la información de los libros.
class BookExportService
{
    // Genera un archivo Excel a partir de una colección de libros y lo devuelve para su descarga.
    public function download(Collection $books, string $filename = 'libros.xlsx'): StreamedResponse
    {
        // Crea una nueva hoja de cálculo.
        $spreadsheet = new Spreadsheet();

        // Obtiene la hoja activa del archivo.
        $sheet = $spreadsheet->getActiveSheet();

        // Asigna el nombre "Libros" a la hoja de cálculo.
        $sheet->setTitle('Libros');

        // Define los encabezados de las columnas del archivo Excel.
        $headers = [
            'A1' => 'Título',
            'B1' => 'Autor',
            'C1' => 'Categoría',
            'D1' => 'Costo',
            'E1' => 'Disponibilidad',
            'F1' => 'Disponibles / Total',
        ];

        // Recorre los encabezados y los coloca en las celdas correspondientes.
        foreach ($headers as $cell => $label) {
            $sheet->setCellValue($cell, $label);
        }

        // Estilo del encabezado
        // Aplica formato visual a la primera fila del documento.
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold' => true, // Muestra los encabezados en negrita.
                'color' => ['rgb' => 'FFFFFF'], // Establece el color de texto blanco.
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID, // Aplica un relleno sólido.
                'startColor' => ['rgb' => '1E3A8A'], // Establece el color de fondo azul.
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER, // Centra el texto horizontalmente.
                'vertical' => Alignment::VERTICAL_CENTER, // Centra el texto verticalmente.
            ],
        ]);

        // Ajusta la altura de la primera fila.
        $sheet->getRowDimension(1)->setRowHeight(24);

        // Establece la segunda fila como punto inicial para insertar los registros.
        $row = 2;

        // Recorre la colección de libros para agregar sus datos al archivo.
        foreach ($books as $book) {
            // Obtiene la cantidad de ejemplares disponibles y el total de ejemplares.
            $available = (int) ($book->available_copies ?? 0);
            $total = (int) ($book->total_copies ?? 0);

            // Determina la disponibilidad del libro según la cantidad de ejemplares disponibles.
            $statusText = $available > 0 ? 'Disponible' : 'No disponible';

            // Agrega el título del libro a la columna A.
            $sheet->setCellValue("A{$row}", (string) $book->title);

            // Agrega el autor del libro a la columna B.
            $sheet->setCellValue("B{$row}", (string) $book->author);

            // Agrega la categoría del libro o indica "Sin categoría" si no tiene una asignada.
            $sheet->setCellValue("C{$row}", (string) ($book->category->name ?? 'Sin categoría'));

            // Agrega el costo del libro a la columna D.
            $sheet->setCellValue("D{$row}", (float) ($book->cost ?? 0));

            // Agrega el estado de disponibilidad a la columna E.
            $sheet->setCellValue("E{$row}", $statusText);

            // Muestra la cantidad de ejemplares disponibles y el total en la columna F.
            $sheet->setCellValue("F{$row}", "{$available} / {$total}");

            // Aplica formato numérico al costo para mostrar dos decimales.
            $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode('#,##0.00');

            // Centra horizontalmente el texto de la columna de disponibilidad.
            $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Centra horizontalmente la cantidad de ejemplares.
            $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Avanza a la siguiente fila para insertar el próximo libro.
            $row++;
        }

        // Ajusta automáticamente el ancho de las columnas según su contenido.
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Crea el escritor encargado de generar el archivo en formato XLSX.
        $writer = new Xlsx($spreadsheet);

        // Devuelve una respuesta que transmite el archivo Excel directamente al navegador.
        return response()->streamDownload(function () use ($writer) {
            // Guarda el contenido del archivo en la salida de descarga.
            $writer->save('php://output');
        }, $filename, [
            // Indica el tipo de contenido correspondiente a un archivo Excel XLSX.
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

            // Permite que el navegador gestione correctamente la caché de la descarga.
            'Cache-Control' => 'max-age=0',
        ]);
    }
}