<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 2: Inheritance (Campus Shop Products)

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

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount percentage must be between 0 and 100.");
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
