<?php
// String
$name = "John Doe";
$greeting = 'Hello';  // Single quotes work too

// Integer
$age = 25;
$year = 2025;

// Float (Decimal)
$price = 19.99;
$pi = 3.14159;

// Boolean
$is_active = true;
$has_paid = false;

// Null
$middle_name = null;

// Array
$colors = array("Red", "Green", "Blue");
$fruits = ["Apple", "Banana", "Orange"];  // Short array syntax (PHP 5.4+)

// Display variables
echo "Name: $name<br>";  // Double quotes parse variables
echo 'Name: $name<br>';  // Single quotes treat as literal text
echo "Age: " . $age . "<br>";  // Concatenation with dot
?>