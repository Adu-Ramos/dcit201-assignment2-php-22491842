<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 4 - Abstraction

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . DIRECTORY_SEPARATOR . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));
    return $filePath;
}

