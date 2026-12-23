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
}