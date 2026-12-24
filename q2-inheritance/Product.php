<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 2: Inheritance

declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    // not final, because the subclasses add to it
    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price = $this->price - ($this->price * $percent / 100);
    }
}
