<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 3 - Polymorphism

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

