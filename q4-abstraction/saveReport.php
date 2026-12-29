<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 4 - Abstraction


require_once __DIR__ . '/Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        if (!mkdir($outputFolder, 0777, true) && !is_dir($outputFolder)) {
            throw new RuntimeException('Could not create output folder.');
        }
    }

    $basename = basename($basename);

    if ($basename === '' || $basename === '.' || $basename === '..') {
        throw new InvalidArgumentException('Invalid report filename.');
    }

    $filename = $basename . '.' . $e->getFileExtension();

    $filePath = $outputFolder . DIRECTORY_SEPARATOR . $filename;

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException('Could not save report.');
    }

    return $filePath;
}