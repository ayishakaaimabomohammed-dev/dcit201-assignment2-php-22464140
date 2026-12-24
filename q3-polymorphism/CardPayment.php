<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 3: Polymorphism

declare(strict_types=1);

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}

    public function getName(): string
    {
        // show only the last 4 digits
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;   // 2.5%
    }
}
