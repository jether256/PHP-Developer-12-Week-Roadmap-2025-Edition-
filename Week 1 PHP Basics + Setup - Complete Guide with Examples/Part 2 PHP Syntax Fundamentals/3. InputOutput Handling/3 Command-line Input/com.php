<?php
echo "What is your name? ";
$name = trim(fgets(STDIN));  // Read from command line
echo "Hello, $name!\n";

echo "Enter a number: ";
$number = (int)trim(fgets(STDIN));
echo "You entered: $number\n";
?>