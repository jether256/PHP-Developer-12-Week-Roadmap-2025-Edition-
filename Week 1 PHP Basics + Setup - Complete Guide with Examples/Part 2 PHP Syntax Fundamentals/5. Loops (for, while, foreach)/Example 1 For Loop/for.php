<?php
// Print numbers 1 to 10
echo "<h3>Numbers 1 to 10:</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo "$i ";
}

// Multiplication table
echo "<h3>Multiplication Table of 5:</h3>";
for ($i = 1; $i <= 12; $i++) {
    $result = 5 * $i;
    echo "5 × $i = $result<br>";
}
?>