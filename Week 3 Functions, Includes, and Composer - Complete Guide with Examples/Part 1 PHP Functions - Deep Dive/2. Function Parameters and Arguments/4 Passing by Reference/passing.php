<?php
// Passing by value (default)
function addFive($num) {
    $num += 5;
    return $num;
}
$value = 10;
$newValue = addFive($value);
echo "Original: $value, New: $newValue<br>"; // Original: 10, New: 15

// Passing by reference (using &)
function addFiveReference(&$num) {
    $num += 5;
}
$value = 10;
addFiveReference($value);
echo "After reference: $value<br>"; // After reference: 15

// Practical example: Modifying array
function addItem(&$array, $item) {
    $array[] = $item;
}
$fruits = ["Apple", "Banana"];
addItem($fruits, "Orange");
print_r($fruits); // ['Apple', 'Banana', 'Orange']

// Caution: Don't overuse references unless needed
?>