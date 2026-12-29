<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 4 - Abstraction


trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}