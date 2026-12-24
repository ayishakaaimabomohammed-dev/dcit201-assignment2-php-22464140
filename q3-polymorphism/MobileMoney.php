<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 3: Polymorphism

declare(strict_types=1);

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        // 10 digits, starting with 0
        if (!preg_match('/^0[0-9]{9}\z/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0");
        }
    }

    public function getName(): string
    {
        return "Mobile Money (" . $this->network->value . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;   // 1%
    }
}
