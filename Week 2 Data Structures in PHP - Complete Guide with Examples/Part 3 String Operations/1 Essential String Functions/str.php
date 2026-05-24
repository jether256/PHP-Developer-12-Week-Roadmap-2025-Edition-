<?php
$text = "Hello World!";
$sentence = "The quick brown fox jumps over the lazy dog";

// 1. String length
echo "Length: " . strlen($text) . "<br>"; // 12

// 2. Convert case
echo strtoupper($text) . "<br>";   // HELLO WORLD!
echo strtolower($text) . "<br>";   // hello world!
echo ucfirst($text) . "<br>";      // Hello world!
echo ucwords($sentence) . "<br>";  // The Quick Brown Fox...

// 3. Substring extraction
echo substr($text, 0, 5) . "<br>";   // Hello
echo substr($text, 6) . "<br>";      // World!
echo substr($text, -6) . "<br>";     // World!

// 4. String position
$pos = strpos($sentence, "fox");
echo "'fox' found at position: $pos<br>"; // 16

if (strpos($sentence, "cat") === false) {
    echo "'cat' not found<br>";
}

// 5. Replace text
$new_text = str_replace("World", "PHP", $text);
echo $new_text . "<br>"; // Hello PHP!

// Replace multiple
$colors = "red, green, blue";
$new_colors = str_replace(["red", "green"], ["pink", "yellow"], $colors);
echo $new_colors . "<br>"; // pink, yellow, blue

// 6. Explode (string to array)
$csv = "apple,banana,orange,mango";
$fruits = explode(",", $csv);
print_r($fruits);

// 7. Implode (array to string)
$fruits = ["Apple", "Banana", "Orange"];
$string = implode(" | ", $fruits);
echo $string . "<br>"; // Apple | Banana | Orange

// 8. Trim whitespace
$dirty = "  Hello World!  ";
echo "Original: '$dirty'<br>";
echo "Trimmed: '" . trim($dirty) . "'<br>";

// 9. String splitting
$text = "Hello";
$chars = str_split($text);
print_r($chars); // ['H','e','l','l','o']

$parts = str_split($text, 2);
print_r($parts); // ['He','ll','o']

// 10. String comparison
$str1 = "Hello";
$str2 = "hello";
if (strcasecmp($str1, $str2) == 0) {
    echo "Strings are equal (case-insensitive)<br>";
}
?>