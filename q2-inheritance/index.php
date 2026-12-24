<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . "/Product.php";
require_once __DIR__ . "/FoodItem.php";
require_once __DIR__ . "/ElectronicItem.php";
require_once __DIR__ . "/SmartPhone.php";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$tv = new ElectronicItem("Nasco 32 inch TV", 1500, "EL-001", 12);
$phone = new SmartPhone("Tecno Spark", 1800, "PH-001", 12, 128);

echo $rice->getSummary() . PHP_EOL;
echo $tv->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;
