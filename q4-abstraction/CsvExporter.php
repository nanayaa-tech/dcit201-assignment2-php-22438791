<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 4 - Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->title . PHP_EOL . implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $stream = fopen('php://temp', 'r+');

        if ($stream === false) {
            throw new RuntimeException('Could not create CSV stream.');
        }

        fputcsv($stream, array_values($row), ',', '"', '');
        rewind($stream);

        $formattedRow = stream_get_contents($stream);
        fclose($stream);
git
        return rtrim($formattedRow === false ? '' : $formattedRow);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}