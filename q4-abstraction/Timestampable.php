<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 4 - Abstraction

trait Timestampable
{
    protected function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

