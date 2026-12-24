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

$momo = new MobileMoney(Network::MTN, "0241234567");
echo $momo->getName() . PHP_EOL;
