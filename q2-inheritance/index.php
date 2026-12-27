//Justina Asiedu

//22471287

//q2-inheritance

<?php

require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "<h1>CAMPUS SHOP PRODUCT SYSTEM</h1>";

// Create two food items
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-12-01"
);

$milk = new FoodItem(
    "Peak Milk",
    45.00,
    "FD-002",
    "2027-12-31"
);

// Create an electronic item
$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy S25",
    8500.00,
    "SP-001",
    12,
    256
);

// Display product summaries
echo "<h2>Product Summaries</h2>";

echo $rice->getSummary() . "<br><br>";

echo $milk->getSummary() . "<br><br>";

echo $laptop->getSummary() . "<br><br>";

echo $phone->getSummary() . "<br><br>";

// Check food expiry
echo "<h2>Food Expiry Status</h2>";

$today = date("Y-m-d");

echo "Jasmine Rice expired: ";

var_dump($rice->isExpired($today));

echo "<br>";

echo "Peak Milk expired: ";

var_dump($milk->isExpired($today));

echo "<br>";

// Apply discount to smartphone
echo "<h2>Smartphone Discount</h2>";

echo "Before discount:<br>";

echo $phone->getSummary() . "<br><br>";

// Apply 10% discount
$phone->applyDiscount(10);

echo "After 10% discount:<br>";

echo $phone->getSummary() . "<br>";

// Test inheritance using instanceof
echo "<h2>Inheritance Testing</h2>";

echo "Is SmartPhone an instance of Product? ";

var_dump($phone instanceof Product);

echo "<br>";

echo "Is SmartPhone an instance of ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "<br>";

// Get parent class
echo "<br>Parent class of SmartPhone: ";

echo get_parent_class($phone);

echo "<br>";

// Get parent class of ElectronicItem
echo "Parent class of ElectronicItem: ";

echo get_parent_class("ElectronicItem");

?>