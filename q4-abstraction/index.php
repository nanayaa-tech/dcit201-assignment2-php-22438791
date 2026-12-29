<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 4 - Abstraction


require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';


$rows = [
    [
        'Student ID' => '10973456',
        'Name' => 'Ryan Reynolds',
        'Course' => 'DCIT 205',
        'Score' => 85
    ],
    [
        'Student ID' => '22325443',
        'Name' => 'Giselle Yeboah',
        'Course' => 'DCIT 205',
        'Score' => 76
    ],
    [
        'Student ID' => '34567890',
        'Name' => 'Portia Frimps',
        'Course' => 'DCIT 205',
        'Score' => 91
    ]
];

$title = 'DCIT 205 Student Scores';
$date = '2026-12-29';


$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);


echo "CSV REPORT" . PHP_EOL;
echo "==========" . PHP_EOL;

$csvReport = $csvExporter->export($rows);
echo $csvReport;


echo PHP_EOL;
echo "MARKDOWN REPORT" . PHP_EOL;
echo "===============" . PHP_EOL;

$markdownReport = $markdownExporter->export($rows);
echo $markdownReport;


echo PHP_EOL;
echo "SAVING REPORTS" . PHP_EOL;
echo "==============" . PHP_EOL;

$csvFile = saveReport($csvExporter, $rows, 'student_scores');
$markdownFile = saveReport($markdownExporter, $rows, 'student_scores');

echo "CSV report saved to: " . $csvFile . PHP_EOL;
echo "Markdown report saved to: " . $markdownFile . PHP_EOL;


echo PHP_EOL;
echo "TESTING ABSTRACT CLASS" . PHP_EOL;
echo "======================" . PHP_EOL;

try {
    $report = new ReportExporter($title, $date);
} catch (Error $error) {
    echo "ReportExporter cannot be instantiated: "
        . $error->getMessage() . PHP_EOL;
}