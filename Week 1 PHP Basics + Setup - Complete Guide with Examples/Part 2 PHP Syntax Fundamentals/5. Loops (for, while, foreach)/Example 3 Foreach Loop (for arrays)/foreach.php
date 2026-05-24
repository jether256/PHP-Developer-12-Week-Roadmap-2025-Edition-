<?php
$fruits = ["Apple", "Banana", "Orange", "Mango"];

// Simple foreach
echo "<h3>My Favorite Fruits:</h3>";
foreach ($fruits as $fruit) {
    echo "- $fruit<br>";
}

// Associative array with key-value pairs
$person = [
    "name" => "John",
    "age" => 30,
    "city" => "New York"
];

foreach ($person as $key => $value) {
    echo ucfirst($key) . ": $value<br>";
}
?>