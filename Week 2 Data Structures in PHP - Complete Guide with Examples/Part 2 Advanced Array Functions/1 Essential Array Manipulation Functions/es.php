<?php
// 1. array_push() - Add elements to end
$fruits = ["Apple", "Banana"];
array_push($fruits, "Orange", "Mango");
print_r($fruits); // ['Apple', 'Banana', 'Orange', 'Mango']

// 2. array_pop() - Remove from end
$last = array_pop($fruits);
echo "Removed: $last<br>"; // Mango

// 3. array_unshift() - Add to beginning
array_unshift($fruits, "Strawberry");
print_r($fruits); // ['Strawberry', 'Apple', 'Banana', 'Orange']

// 4. array_shift() - Remove from beginning
$first = array_shift($fruits);
echo "Removed from start: $first<br>"; // Strawberry

// 5. array_merge() - Combine arrays
$arr1 = [1, 2, 3];
$arr2 = [4, 5, 6];
$merged = array_merge($arr1, $arr2);
print_r($merged); // [1,2,3,4,5,6]

// 6. array_slice() - Extract portion
$numbers = [10, 20, 30, 40, 50];
$slice = array_slice($numbers, 1, 3); // Start at index 1, take 3 elements
print_r($slice); // [20,30,40]

// 7. array_splice() - Remove/replace portion
$colors = ["Red", "Green", "Blue", "Yellow"];
array_splice($colors, 1, 2, ["Purple", "Orange"]);
print_r($colors); // ['Red', 'Purple', 'Orange', 'Yellow']

// 8. in_array() - Check if value exists
if (in_array("Red", $colors)) {
    echo "Red is in the array!<br>";
}

// 9. array_search() - Find key by value
$key = array_search("Orange", $colors);
echo "Orange found at index: $key<br>";

// 10. array_key_exists() - Check if key exists
$person = ["name" => "John", "age" => 30];
if (array_key_exists("age", $person)) {
    echo "Age key exists!<br>";
}
?>