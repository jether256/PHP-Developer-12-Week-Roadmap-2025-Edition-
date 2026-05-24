<?php
// Using func_get_args() (old way)
function sumOld() {
    $total = 0;
    $args = func_get_args();
    foreach ($args as $arg) {
        $total += $arg;
    }
    return $total;
}

// Using variadic arguments (PHP 5.6+)
function sum(...$numbers) {
    return array_sum($numbers);
}

echo sum(1, 2, 3, 4, 5) . "<br>"; // 15

// Combining regular and variadic parameters
function processOrder($product, ...$quantities) {
    echo "Product: $product<br>";
    echo "Quantities: " . implode(", ", $quantities) . "<br>";
}

processOrder("Laptop", 2, 3, 1);

// Type-hinted variadic
function addNumbers(int ...$numbers): int {
    return array_sum($numbers);
}
echo addNumbers(5, 10, 15) . "<br>"; // 30
?>