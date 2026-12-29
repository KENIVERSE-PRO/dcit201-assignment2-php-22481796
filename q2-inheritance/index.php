<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 2: Inheritance - Test Program

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Q2: Inheritance (Campus Shop Products) ===\n\n";

$today = "2026-12-28";

$expiredRice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2025-11-30");
$freshMilk   = new FoodItem("Peak Milk Tin", 25.50, "FD-002", "2027-06-15");
$laptop      = new ElectronicItem("HP Pavilion 15", 8500.00, "EL-101", 24);
$phone       = new SmartPhone("Samsung Galaxy A55", 4200.00, "SP-201", 12, 256);

echo $expiredRice->getSummary() . "\n";
echo $freshMilk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Is Jasmine Rice expired on $today? " . ($expiredRice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is Peak Milk expired on $today? " . ($freshMilk->isExpired($today) ? "Yes" : "No") . "\n\n";

echo "Applying 10% discount to smartphone...\n";
$phone->applyDiscount(10);
echo "Updated phone: " . $phone->getSummary() . "\n\n";

echo "Is \$phone instanceof Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent class of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
