<?php
// Simple function
function greet() {
    echo "Hello, World!<br>";
}
greet(); // Call the function

// Function with parameters
function greetPerson($name) {
    echo "Hello, $name!<br>";
}
greetPerson("Alice");

// Function with return value
function add($a, $b) {
    return $a + $b;
}
$sum = add(5, 3);
echo "Sum: $sum<br>";
?>