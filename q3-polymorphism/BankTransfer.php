<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 3 - Polymorphism


require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return $this->bankName . ' Bank Transfer';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}