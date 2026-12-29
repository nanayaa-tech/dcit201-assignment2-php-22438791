<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 3 - Polymorphism


interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}