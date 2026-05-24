<?php
// Function without parameters
function sayHello() {
    echo "Hello!<br>";
}

// Function with parameters
function greet($name) {
    echo "Hello, $name!<br>";
}

// Function with return value
function add($a, $b) {
    return $a + $b;
}

// Function with default parameters
function multiply($a, $b = 2) {
    return $a * $b;
}

// Calling functions
sayHello();
greet("Alice");
$sum = add(5, 3);
echo "Sum: $sum<br>";
echo "5 × 2 = " . multiply(5) . "<br>";
echo "5 × 3 = " . multiply(5, 3) . "<br>";
?>