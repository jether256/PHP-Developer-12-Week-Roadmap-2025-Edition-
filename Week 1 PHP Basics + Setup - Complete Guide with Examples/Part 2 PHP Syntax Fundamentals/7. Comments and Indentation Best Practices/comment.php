<?php
// Single line comment

# Alternative single line comment (less common)

/*
   Multi-line comment
   Can span multiple lines
   Useful for documentation
*/

/**
 * Documentation block for functions
 * @param string $name User's name
 * @param int $age User's age
 * @return string Formatted greeting
 */
function formatGreeting(string $name, int $age): string {
    // Indentation: 4 spaces or 1 tab (be consistent)
    $greeting = "Hello, $name!";
    
    if ($age >= 18) {
        // Nested code indented further
        $greeting .= " You are an adult.";
    } else {
        $greeting .= " You are a minor.";
    }
    
    return $greeting;
}

// Proper spacing improves readability
$result = formatGreeting("John", 25);
echo $result;
?>