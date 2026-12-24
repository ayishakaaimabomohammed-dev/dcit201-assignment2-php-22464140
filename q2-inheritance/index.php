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
// a second food item, already expired
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-01-15");
echo $milk->getSummary() . PHP_EOL;

$today = "2026-12-24";
echo PHP_EOL . "Is the rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . PHP_EOL;
echo "Is the milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . PHP_EOL;

// discount on the phone
$phone->applyDiscount(10);
echo PHP_EOL . "After 10% discount: " . $phone->getSummary() . PHP_EOL;

// show that a SmartPhone is a Product
echo PHP_EOL . "Is the phone a Product? " . ($phone instanceof Product ? "Yes" : "No") . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class("ElectronicItem") . PHP_EOL;
