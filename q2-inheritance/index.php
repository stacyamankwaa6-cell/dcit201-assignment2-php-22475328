<?php
// Name: Stacy Amankwaa | ID: 22475328 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-12-01");
$tv = new ElectronicItem("LED TV 32 inch", 1500, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2000, "PH-001", 24, 128);

foreach ([$rice, $milk, $tv, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = "2026-12-29";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? " is expired" : " is not expired") . "\n";
}

$phone->applyDiscount(10);
echo "After 10% off: " . $phone->getSummary() . "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

foreach ([SmartPhone::class, ElectronicItem::class, Product::class, FoodItem::class] as $class) {
    echo "Phone instanceof {$class}: " . ($phone instanceof $class ? "yes" : "no") . "\n";
}
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
