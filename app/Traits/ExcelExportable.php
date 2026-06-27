<?php

namespace App\Traits;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Illuminate\Support\LazyCollection;

trait ExcelExportable
{
    protected function exportToExcel(array $data, array $headers, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $this->writeHeaders($sheet, $headers);

        $rowNum = 2;
        foreach ($data as $row) {
            $col = 'A';
            foreach ($row as $value) {
                $sheet->setCellValue($col . $rowNum, $value);
                $col++;
            }
            $rowNum++;
        }

        $this->autoSizeColumns($sheet, count($headers));

        return $this->saveAndDownload($spreadsheet, $filename);
    }

    /**
     * Export data from a query builder using chunk() to avoid loading all
     * records into memory at once. Ideal for large datasets (10k+ rows).
     *
     * @param  \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder  $query
     * @param  array  $headers  Column headers
     * @param  string  $filename  Output filename (without extension)
     * @param  callable  $rowMapper  fn($record) => [col1, col2, ...]
     * @param  int  $chunkSize  Records per chunk (default 500)
     */
    protected function exportFromQuery(
        $query,
        array $headers,
        string $filename,
        callable $rowMapper,
        int $chunkSize = 500
    ): \Symfony\Component\HttpFoundation\BinaryFileResponse {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $this->writeHeaders($sheet, $headers);

        $rowNum = 2;
        $query->chunk($chunkSize, function ($records) use ($sheet, &$rowNum, $rowMapper) {
            foreach ($records as $record) {
                $row = $rowMapper($record);
                $col = 'A';
                foreach ($row as $value) {
                    $sheet->setCellValue($col . $rowNum, $value);
                    $col++;
                }
                $rowNum++;
            }
        });

        $this->autoSizeColumns($sheet, count($headers));

        return $this->saveAndDownload($spreadsheet, $filename);
    }

    private function writeHeaders($sheet, array $headers): void
    {
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }
    }

    private function autoSizeColumns($sheet, int $columnCount): void
    {
        for ($i = 1; $i <= $columnCount; $i++) {
            $colLetter = Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }
    }

    private function saveAndDownload(Spreadsheet $spreadsheet, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $writer = new Xlsx($spreadsheet);
        $fileName = $filename . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }
}
