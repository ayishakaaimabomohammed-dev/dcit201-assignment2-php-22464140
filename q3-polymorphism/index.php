<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 3: Polymorphism

declare(strict_types=1);

require_once __DIR__ . "/Network.php";
require_once __DIR__ . "/PaymentMethod.php";
require_once __DIR__ . "/MobileMoney.php";
require_once __DIR__ . "/CardPayment.php";
require_once __DIR__ . "/CashPayment.php";
require_once __DIR__ . "/BankTransfer.php";

require_once __DIR__ . "/checkout.php";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$amount = 200;
$totalFees = 0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo "Total of all fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

// an invalid number should be rejected
try {
    $bad = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}
