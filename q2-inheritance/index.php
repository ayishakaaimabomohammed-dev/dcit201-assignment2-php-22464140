<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . "/Product.php";

$rice = new Product("Jasmine Rice 5kg", 120, "FD-001");
echo $rice->getSummary() . PHP_EOL;
