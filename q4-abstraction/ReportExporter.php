<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 4 - Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return PHP_EOL .
            'Total records: ' . $count . PHP_EOL .
            $this->stamp($this->date) . PHP_EOL;
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('Cannot export an empty report.');
        }

        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns) . PHP_EOL;

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . PHP_EOL;
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }

    abstract public function getFileExtension(): string;
}