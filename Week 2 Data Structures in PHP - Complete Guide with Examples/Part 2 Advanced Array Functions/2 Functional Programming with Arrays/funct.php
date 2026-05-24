<?php
// array_map() - Apply function to each element
$numbers = [1, 2, 3, 4, 5];
$squared = array_map(function($n) {
    return $n * $n;
}, $numbers);
print_r($squared); // [1,4,9,16,25]

// With named function
function double($n) {
    return $n * 2;
}
$doubled = array_map('double', $numbers);
print_r($doubled); // [2,4,6,8,10]

// array_filter() - Filter elements
$numbers = [1, 2, 3, 4, 5, 6];
$evens = array_filter($numbers, function($n) {
    return $n % 2 == 0;
});
print_r($evens); // [2,4,6] (keys preserved)

// Re-index after filter
$evens = array_values($evens);
print_r($evens); // [2,4,6]

// array_reduce() - Reduce to single value
$numbers = [10, 20, 30, 40];
$sum = array_reduce($numbers, function($carry, $item) {
    return $carry + $item;
}, 0);
echo "Sum: $sum<br>"; // 100

// Find maximum using reduce
$max = array_reduce($numbers, function($carry, $item) {
    return $item > $carry ? $item : $carry;
}, $numbers[0]);
echo "Max: $max<br>"; // 40
?>