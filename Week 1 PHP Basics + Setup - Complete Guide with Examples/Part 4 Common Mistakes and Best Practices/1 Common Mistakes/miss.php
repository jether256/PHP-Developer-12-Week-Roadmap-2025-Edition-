<?php
// MISTAKE 1: Missing semicolons
echo "Hello"  // Missing semicolon - Parse error

// MISTAKE 2: Using = instead of == for comparison
if ($x = 5) {  // This ASSIGNS 5 to $x, doesn't compare
    echo "This always runs";
}

// MISTAKE 3: Not escaping user input (security risk!)
$name = $_GET['name'];
echo "Hello $name";  // XSS vulnerability!

// MISTAKE 4: Using wrong quotes
echo 'Variable: $name';  // Outputs: Variable: $name (literal)

// MISTAKE 5: Forgetting $ before variables
name = "John";  // Error - missing $
?>