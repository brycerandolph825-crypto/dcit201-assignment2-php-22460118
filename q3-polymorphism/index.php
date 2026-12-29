//Agyeman Randolph Kwesi
//22460118
//Q3

<?php

declare(strict_types=1);

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return "Amount: GHS " . number_format($amount, 2)
        . " | Method: " . $method->getName()
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($amount + $fee, 2);
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0;

foreach ($methods as $method) {
    echo checkout($method, 200) . "\n";
    $totalFees += $method->getFee(200);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
