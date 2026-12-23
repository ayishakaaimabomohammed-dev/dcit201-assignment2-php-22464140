<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 1: Encapsulation

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];   // course code => score

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        // the ID must be exactly 8 digits
        if (!preg_match('/^[0-9]{8}\z/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits");
        }

        // use setName so the name is trimmed and checked too
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === "") {
            throw new InvalidArgumentException("Name cannot be empty");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // the code must look like DCIT 201
        if (!preg_match('/^[A-Z]{4} [0-9]{3}\z/', $courseCode)) {
            return false;
        }

        // the score must be from 0 to 100
        if ($score < 0 || $score > 100) {
            return false;
        }

        // the course must not be added already
        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        // gives null if the course has not been added
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        // avoid dividing by zero
        if ($this->getCourseCount() === 0) {
            return 0;
        }

        $total = array_sum($this->scores);
        return round($total / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        // match checks from the top and stops at the first true line
        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}
