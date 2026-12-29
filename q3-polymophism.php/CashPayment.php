<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash on Delivery";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
