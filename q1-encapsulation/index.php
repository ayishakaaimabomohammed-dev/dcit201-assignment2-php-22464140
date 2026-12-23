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

echo PHP_EOL . "Average with no scores: " . $student->getAverage() . PHP_EOL;

// valid scores
echo "DCIT 201 (85): " . ($student->addScore("DCIT 201", 85) ? "added" : "rejected") . PHP_EOL;
echo "MATH 220 (72.5): " . ($student->addScore("MATH 220", 72.5) ? "added" : "rejected") . PHP_EOL;
echo "CBAS 210 (66): " . ($student->addScore("CBAS 210", 66) ? "added" : "rejected") . PHP_EOL;

// cases that should fail
echo "Score above 100: " . ($student->addScore("DCIT 203", 105) ? "added" : "rejected") . PHP_EOL;
echo "Duplicate course: " . ($student->addScore("DCIT 201", 90) ? "added" : "rejected") . PHP_EOL;
echo "Bad course code: " . ($student->addScore("dcit201", 70) ? "added" : "rejected") . PHP_EOL;

echo "DCIT 201 score: " . $student->getScore("DCIT 201") . PHP_EOL;
echo "Number of courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

// grades
echo PHP_EOL . "DCIT 201 grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "MATH 220 grade: " . $student->getGrade("MATH 220") . PHP_EOL;
echo "CBAS 210 grade: " . $student->getGrade("CBAS 210") . PHP_EOL;
echo "STAT 111 grade: " . $student->getGrade("STAT 111") . PHP_EOL;

// $scores is private, so this should fail
try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}

// $studentId is readonly, so this should fail
try {
    $student->studentId = "11111111";
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}

echo "ID is still: " . $student->studentId . PHP_EOL;
