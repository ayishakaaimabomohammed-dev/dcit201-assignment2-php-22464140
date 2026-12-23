<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 1: Encapsulation

declare(strict_types=1);

require_once __DIR__ . "/StudentRecord.php";

$student = new StudentRecord("22464140", "  Mohammed Ayisha  ");
echo "ID: " . $student->studentId . PHP_EOL;
echo "Name: " . $student->getName() . PHP_EOL;

// an empty name should be rejected
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}

// a wrong ID should be rejected
try {
    $bad = new StudentRecord("123", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}