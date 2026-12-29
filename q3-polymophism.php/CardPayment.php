<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        $last4 = substr($this->cardNumber, -4);
        return "Card (**** {$last4})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
