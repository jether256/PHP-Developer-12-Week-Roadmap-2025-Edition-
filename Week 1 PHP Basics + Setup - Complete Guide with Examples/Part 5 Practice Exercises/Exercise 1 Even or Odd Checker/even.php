<?php
// Write a function that checks if a number is even or odd
// Your code here...
function checkEvenOdd($number) {
    if ($number % 2 == 0) {
        return "$number is even";
    } else {
        return "$number is odd";
    }
}
echo checkEvenOdd(7);  // Output: 7 is odd