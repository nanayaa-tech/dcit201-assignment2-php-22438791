<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa -  22438791
// Question 4 - Abstraction


require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title . PHP_EOL . PHP_EOL;

        $header .= '| ' . implode(' | ', $columns) . ' |' . PHP_EOL;

        $header .= '| ' . implode(
            ' | ',
            array_fill(0, count($columns), '---')
        ) . ' |';

        return $header;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            function ($value): string {
                $value = (string) $value;
                $value = str_replace('|', '\\|', $value);

                return str_replace(["\r", "\n"], ' ', $value);
            },
            array_values($row)
        );

        return '| ' . implode(' | ', $values) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . PHP_EOL .
            '**Total records:** ' . $count . PHP_EOL . PHP_EOL .
            $this->stamp($this->date) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}