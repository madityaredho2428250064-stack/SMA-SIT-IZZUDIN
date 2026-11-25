<?php

namespace App\Services;

use Shuchkin\SimpleXLSX;
use Shuchkin\SimpleXLSXGen;

class ExcelService
{
    /**
     * Read rows from an uploaded XLSX or CSV file.
     *
     * @return array<int, array<int, mixed>>
     */
    public function readRows(string $filePath, string $extension): array
    {
        $extension = strtolower($extension);

        if ($extension === 'xlsx') {
            if ($xlsx = SimpleXLSX::parse($filePath)) {
                return $xlsx->rows();
            }

            throw new \Exception('Gagal membaca file Excel (.xlsx): ' . SimpleXLSX::parseError());
        }

        if ($extension === 'csv') {
            return $this->readCsv($filePath);
        }

        throw new \Exception('Format file tidak didukung. Mohon gunakan format .xlsx atau .csv');
    }

    /**
     * Read CSV rows safely with delimiter auto-detection.
     *
     * @return array<int, array<int, mixed>>
     */
    protected function readCsv(string $filePath): array
    {
        $rows = [];
        if (($handle = fopen($filePath, 'r')) !== false) {
            // Check first line to detect separator (, or ;)
            $firstLine = fgets($handle);
            rewind($handle);

            $delimiter = ',';
            if ($firstLine !== false && substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
                $delimiter = ';';
            }

            while (($data = fgetcsv($handle, 10000, $delimiter)) !== false) {
                // Remove BOM if present on first item
                if (isset($data[0])) {
                    $data[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', (string) $data[0]);
                }
                $rows[] = $data;
            }
            fclose($handle);
        }

        return $rows;
    }

    /**
     * Generate and download an XLSX file from an array of rows.
     */
    public function downloadXlsx(array $rows, string $filename = 'export.xlsx'): void
    {
        $xlsx = SimpleXLSXGen::fromArray($rows);
        $xlsx->downloadAs($filename);
        exit;
    }
}
