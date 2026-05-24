<?php
// Storing key-value pairs
$person = [
    "name" => "John Doe",
    "age" => 30,
    "email" => "john@example.com",
    "is_active" => true
];

// Alternative syntax
$product = array(
    "id" => 101,
    "name" => "Laptop",
    "price" => 999.99,
    "in_stock" => true
);

// Adding elements to associative array
$person["city"] = "New York";
$person["country"] = "USA";

echo "<pre>";
print_r($person);
echo "</pre>";
?>