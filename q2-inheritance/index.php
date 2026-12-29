<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 2 - Inheritance


require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';


$food1 = new FoodItem(
    'Don Simon Cranberry 1L',
    65.00,
    'FD-001',
    '2026-03-19'
);

$food2 = new FoodItem(
    'Sugar cubes',
    50.00,
    'FD-002',
    '2027-06-30'
);

$electronic = new ElectronicItem(
    'Bluetooth Speaker',
    300.00,
    'EL-001',
    12
);

$phone = new SmartPhone(
    'Android Smartphone',
    3000.00,
    'PH-001',
    24,
    256
);


echo "CAMPUS SHOP PRODUCTS" . PHP_EOL;
echo "====================" . PHP_EOL;

echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;


echo PHP_EOL . "EXPIRY CHECK" . PHP_EOL;

$today = '2026-12-28';

echo "Don Simon Cranberry 1L expired? ";

echo $food1->isExpired($today) ? "Yes" : "No";
echo PHP_EOL;

echo "Sugar cubes expired? ";

echo $food2->isExpired($today) ? "Yes" : "No";
echo PHP_EOL;


echo PHP_EOL . "SMARTPHONE DISCOUNT" . PHP_EOL;

echo "Original price: GHS "
    . number_format($phone->getPrice(), 2) . PHP_EOL;

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . PHP_EOL;

echo $phone->getSummary() . PHP_EOL;


echo PHP_EOL . "INHERITANCE TEST" . PHP_EOL;

echo "Is SmartPhone a Product? ";

echo $phone instanceof Product ? "Yes" : "No";
echo PHP_EOL;

echo "SmartPhone's direct parent class: "
    . get_parent_class($phone) . PHP_EOL;

echo "Is SmartPhone a subclass of Product? ";

echo is_subclass_of($phone, Product::class) ? "Yes" : "No";
echo PHP_EOL;
