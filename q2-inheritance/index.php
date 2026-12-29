<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 2 - Inheritance test

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$foodOne = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-01-10');
$foodTwo = new FoodItem('Milk 1L', 35.00, 'FD-002', '2027-06-30');
$computer = new ElectronicItem('Laptop', 4500.00, 'EL-010', 24);
$phone = new SmartPhone('Campus Smartphone', 2800.00, 'SP-020', 12, 256);

echo $foodOne->getSummary() . PHP_EOL;
echo $foodTwo->getSummary() . PHP_EOL;
echo $computer->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;
echo $foodOne->getSku() . ' expired? ' . ($foodOne->isExpired('2026-12-28') ? 'Yes' : 'No') . PHP_EOL;
echo $foodTwo->getSku() . ' expired? ' . ($foodTwo->isExpired('2026-12-28') ? 'Yes' : 'No') . PHP_EOL;
$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Direct parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;

