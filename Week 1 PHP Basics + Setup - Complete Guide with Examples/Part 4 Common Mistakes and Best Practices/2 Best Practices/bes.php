<?php
// BEST PRACTICE 1: Always escape output
echo "Hello " . htmlspecialchars($_GET['name']);

// BEST PRACTICE 2: Use strict comparison
if ($x === 5) {  // Checks type AND value
    echo "x is exactly integer 5";
}

// BEST PRACTICE 3: Use descriptive variable names
$user_age = 25;  // Good
$a = 25;         // Bad

// BEST PRACTICE 4: Use consistent naming convention
$camelCase = "variables";     // Common for PHP
$snake_case = "also common";
CLASS_NAME = "constants";     // UPPERCASE for constants

// BEST PRACTICE 5: Check if variables exist before using
if (isset($_POST['submit'])) {
    // Process form
}

// BEST PRACTICE 6: Use meaningful error messages
if ($age < 0) {
    throw new Exception("Age cannot be negative");
}
?>