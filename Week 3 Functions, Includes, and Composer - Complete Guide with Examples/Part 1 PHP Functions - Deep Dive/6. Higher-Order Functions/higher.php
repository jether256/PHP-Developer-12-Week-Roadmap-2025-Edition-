<?php
// Function that returns a function
function createMultiplier($factor) {
    return function($number) use ($factor) {
        return $number * $factor;
    };
}

$double = createMultiplier(2);
$triple = createMultiplier(3);

echo "Double 5: " . $double(5) . "<br>";  // 10
echo "Triple 5: " . $triple(5) . "<br>";  // 15

// Function that accepts a function
function applyOperation($a, $b, $operation) {
    return $operation($a, $b);
}

$add = fn($x, $y) => $x + $y;
$multiply = fn($x, $y) => $x * $y;

echo applyOperation(5, 3, $add);      // 8
echo applyOperation(5, 3, $multiply); // 15

// Practical: Data pipeline
$pipeline = [
    fn($x) => $x * 2,
    fn($x) => $x + 10,
    fn($x) => $x / 3
];

$result = array_reduce($pipeline, function($carry, $fn) {
    return $fn($carry);
}, 5); // Start with 5
echo "Pipeline result: $result<br>"; // (5*2+10)/3 = 6.66...
?>