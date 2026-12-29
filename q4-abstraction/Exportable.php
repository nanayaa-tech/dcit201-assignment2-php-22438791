<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 4 - Abstraction


interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}