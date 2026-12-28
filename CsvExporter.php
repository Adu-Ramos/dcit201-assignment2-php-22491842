<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 4 - Abstraction

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            static fn($value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        ));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

