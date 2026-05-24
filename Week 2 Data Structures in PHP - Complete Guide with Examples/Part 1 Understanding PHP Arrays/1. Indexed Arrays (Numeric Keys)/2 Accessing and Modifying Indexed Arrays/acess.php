<?php
$fruits = ["Apple", "Banana", "Orange", "Mango"];

// Access by index
echo "First fruit: " . $fruits[0] . "<br>";     // Apple
echo "Second fruit: " . $fruits[1] . "<br>";    // Banana

// Modify an element
$fruits[2] = "Grape";  // Change Orange to Grape
echo "Modified array: ";
print_r($fruits);

// Get array length
$count = count($fruits);
echo "<br>Number of fruits: $count<br>";

// Loop through indexed array
echo "<h3>All fruits:</h3>";
for ($i = 0; $i < count($fruits); $i++) {
    echo "- " . $fruits[$i] . "<br>";
}

// Better way: foreach loop
echo "<h3>Using foreach:</h3>";
foreach ($fruits as $fruit) {
    echo "- $fruit<br>";
}
?>