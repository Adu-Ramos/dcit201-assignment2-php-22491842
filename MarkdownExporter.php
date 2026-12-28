<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 4 - Abstraction

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return '# ' . $this->title . PHP_EOL
            . '| ' . implode(' | ', $columns) . ' |' . PHP_EOL
            . '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map('strval', array_values($row))) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

