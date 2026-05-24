<?php
// Basic anonymous function
$greet = function($name) {
    echo "Hello, $name!<br>";
};
$greet("John"); // Hello, John!

// Anonymous function as callback
$numbers = [1, 2, 3, 4, 5];
$doubled = array_map(function($n) {
    return $n * 2;
}, $numbers);
print_r($doubled); // [2,4,6,8,10]

// Closure with 'use' to inherit variables
$multiplier = 3;
$multiply = function($number) use ($multiplier) {
    return $number * $multiplier;
};
echo $multiply(5) . "<br>"; // 15

// Practical: Filtering with closure
$users = [
    ["name" => "John", "age" => 25],
    ["name" => "Jane", "age" => 30],
    ["name" => "Bob", "age" => 17]
];

$adults = array_filter($users, function($user) {
    return $user['age'] >= 18;
});
print_r($adults);

// Arrow functions (PHP 7.4+) - shorter syntax
$numbers = [1, 2, 3, 4, 5];
$squared = array_map(fn($n) => $n * $n, $numbers);
print_r($squared); // [1,4,9,16,25]

// Arrow function with multiple parameters
$add = fn($a, $b) => $a + $b;
echo $add(5, 3) . "<br>"; // 8
?>