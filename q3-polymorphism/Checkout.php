<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 3 - Polymorphism


require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return
        "Payment Method: " . $method->getName() . PHP_EOL .
        "Amount: GHS " . number_format($amount, 2) . PHP_EOL .
        "Fee: GHS " . number_format($fee, 2) . PHP_EOL .
        "Total: GHS " . number_format($total, 2) . PHP_EOL;
}