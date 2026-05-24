<?php
// Indexed array sorting
$fruits = ["Banana", "Apple", "Mango", "Orange"];
sort($fruits);  // Ascending (reassigns keys)
print_r($fruits); // ['Apple', 'Banana', 'Mango', 'Orange']

rsort($fruits); // Descending
print_r($fruits); // ['Orange', 'Mango', 'Banana', 'Apple']

// Associative array sorting (preserve keys)
$ages = ["John" => 25, "Alice" => 30, "Bob" => 20];
asort($ages);  // Sort by value (ascending)
print_r($ages); // ['Bob'=>20, 'John'=>25, 'Alice'=>30]

arsort($ages); // Sort by value (descending)

ksort($ages);  // Sort by key (ascending)
print_r($ages); // ['Alice'=>30, 'Bob'=>20, 'John'=>25]

krsort($ages); // Sort by key (descending)

// Custom sort with user-defined function
$numbers = [3, 1, 4, 1, 5, 9, 2];
usort($numbers, function($a, $b) {
    return $a <=> $b; // Spaceship operator (PHP 7+)
});
print_r($numbers);
?>