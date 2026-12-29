<?php
declare(strict_types=1);

// Name: Adu Fosu Ramos
// Student ID: 22491842
// Question: 3 - Polymorphism test

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4532123412349876'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $totalFees += $method->getFee(200.00);
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $error) {
    echo 'Invalid mobile money rejected: ' . $error->getMessage() . PHP_EOL;
}

