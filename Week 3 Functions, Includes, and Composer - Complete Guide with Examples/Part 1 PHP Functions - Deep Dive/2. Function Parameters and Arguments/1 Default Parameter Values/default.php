<?php
function makeCoffee($type = "cappuccino") {
    return "Making a cup of $type.<br>";
}

echo makeCoffee();           // Making a cup of cappuccino.
echo makeCoffee("espresso"); // Making a cup of espresso.

// Default parameters must be on the right
function greetWithTitle($name, $title = "Mr.") {
    return "Hello $title $name<br>";
}
echo greetWithTitle("Smith");     // Hello Mr. Smith
echo greetWithTitle("Johnson", "Dr."); // Hello Dr. Johnson
?>