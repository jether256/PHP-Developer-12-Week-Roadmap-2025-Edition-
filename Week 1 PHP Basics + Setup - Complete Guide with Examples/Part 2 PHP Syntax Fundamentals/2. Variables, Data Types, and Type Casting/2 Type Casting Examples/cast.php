<?php
$number = "123.45";
$int_number = (int)$number;     // Cast to integer: 123
$float_number = (float)$number;  // Cast to float: 123.45
$string_number = (string)$int_number;  // Cast to string: "123"

$value = 0;
$bool_value = (bool)$value;  // false (0 = false, non-zero = true)

echo "Original: $number (string)<br>";
echo "As integer: $int_number<br>";
echo "As float: $float_number<br>";
echo "As boolean: " . ($bool_value ? 'true' : 'false') . "<br>";
?>