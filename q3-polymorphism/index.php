<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 3 - Polymorphism


require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/Checkout.php';


$payments = [
    new MobileMoney(Network::MTN, '0244543421'),
    new CardPayment('1965437990532216'),
    new CashPayment(),
    new BankTransfer('GCB')
];

$amount = 200.00;
$totalFees = 0.0;

echo "ONLINE CHECKOUT SYSTEM" . PHP_EOL;
echo "======================" . PHP_EOL;

foreach ($payments as $payment) {
    echo PHP_EOL;
    echo checkout($payment, $amount);

    $totalFees += $payment->getFee($amount);

    echo "----------------------" . PHP_EOL;
}


echo PHP_EOL;
echo "TOTAL FEES" . PHP_EOL;
echo "===========" . PHP_EOL;
echo "Total fees collected: GHS "
    . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL;
echo "TESTING INVALID MOBILE MONEY NUMBER" . PHP_EOL;
echo "===================================" . PHP_EOL;

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        '0596112154'
    );

    echo "Mobile money payment created successfully." . PHP_EOL;

} catch (InvalidArgumentException $error) {
    echo "Invalid mobile money number rejected: "
        . $error->getMessage() . PHP_EOL;
}