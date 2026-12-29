<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return
        "Amount: GHS " . number_format($amount, 2) . PHP_EOL .
        "Payment Method: " . $method->getName() . PHP_EOL .
        "Fee: GHS " . number_format($fee, 2) . PHP_EOL .
        "Total: GHS " . number_format($total, 2);
}
