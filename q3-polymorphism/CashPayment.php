<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 3 - Polymorphism


require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash Payment';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}