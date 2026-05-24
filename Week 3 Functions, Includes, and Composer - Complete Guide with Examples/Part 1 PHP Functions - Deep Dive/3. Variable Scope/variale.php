<?php
// Global scope
$globalVar = "I'm global";

function testScope() {
    // Local scope - cannot access $globalVar directly
    $localVar = "I'm local";
    
    // Access global variable using 'global' keyword
    global $globalVar;
    echo "Inside function: $globalVar<br>";
    
    // Or using $GLOBALS array
    echo "Via GLOBALS: " . $GLOBALS['globalVar'] . "<br>";
    
    // Static variable (persists between calls)
    static $counter = 0;
    $counter++;
    echo "Function called $counter time(s)<br>";
}

testScope();
testScope();
testScope();

// Cannot access local variable outside
// echo $localVar; // Error!

// Modifying global variable
$counter = 0;
function increment() {
    global $counter;
    $counter++;
}
increment();
increment();
echo "Global counter: $counter<br>"; // 2

// Constants are always global
define("SITE_NAME", "My Website");
function showSiteName() {
    echo SITE_NAME . "<br>"; // Works fine
}
showSiteName();
?>