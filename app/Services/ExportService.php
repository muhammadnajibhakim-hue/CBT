<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportService
{
    /**
     * Ekspor data tabel menjadi file PDF menggunakan DomPDF.
     *
     * @param  list<string>  $headings
     * @param  list<list<string|int|float|null>>  $rows
     */
    public function exportPdf(string $title, array $headings, array $rows, string $filename): Response
    {
        $pdf = Pdf::loadView('admin.exports.table-pdf', [
            'title' => $title,
            'headings' => $headings,
            'rows' => $rows,
            'printedAt' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    /**
     * Ekspor data tabel menjadi file Excel (.xlsx) menggunakan OpenSpout.
     *
     * @param  list<string>  $headings
     * @param  list<list<string|int|float|null>>  $rows
     */
    public function exportExcel(string $sheetTitle, array $headings, array $rows, string $filename): BinaryFileResponse
    {
        $directory = storage_path('app/private/exports');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $tempPath = $directory.DIRECTORY_SEPARATOR.uniqid('export_', true).'.xlsx';

        $writer = new Writer;
        $writer->openToFile($tempPath);
        $writer->getCurrentSheet()->setName(mb_substr($sheetTitle, 0, 31));
        $writer->addRow(Row::fromValues($headings));

        foreach ($rows as $row) {
            $writer->addRow(Row::fromValues($row));
        }

        $writer->close();

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
