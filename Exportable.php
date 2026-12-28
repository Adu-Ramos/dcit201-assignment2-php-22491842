<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 4 - Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

