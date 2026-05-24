<?php
// Method 1: Using array() function
$colors = array("Red", "Green", "Blue");

// Method 2: Short array syntax (recommended for PHP 5.4+)
$fruits = ["Apple", "Banana", "Orange", "Mango"];

// Method 3: Adding elements one by one
$cars = [];
$cars[0] = "Toyota";
$cars[1] = "Honda";
$cars[2] = "Ford";

// PHP automatically assigns numeric keys
$animals[] = "Dog";  // key 0
$animals[] = "Cat";  // key 1
$animals[] = "Bird"; // key 2

// Display entire array
echo "<pre>";
print_r($fruits);
echo "</pre>";

// Or use var_dump for more details
var_dump($fruits);
?>