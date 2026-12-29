//Agyeman Randolph Kwesi
//22460118
//Q2

<?php

declare(strict_types=1);

require "products.php";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18, "FD-002", "2026-01-15");
$tv = new ElectronicItem("LED TV", 2500, "EL-001", 24);
$phone = new SmartPhone("Galaxy A15", 1800, "PH-001", 12, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = date("Y-m-d");
echo "Rice expired: " . ($rice->isExpired($today) ? "yes" : "no") . "\n";
echo "Milk expired: " . ($milk->isExpired($today) ? "yes" : "no") . "\n";

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";
echo "Phone SKU: " . $phone->getSku() . ", price: " . $phone->getPrice() . "\n";

echo "SmartPhone is a Product: " . ($phone instanceof Product ? "yes" : "no") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(get_parent_class($phone)) . "\n";