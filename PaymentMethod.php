<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 3 - Polymorphism

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

