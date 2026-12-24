<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 3: Polymorphism

declare(strict_types=1);

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;   // flat fee
    }
}
