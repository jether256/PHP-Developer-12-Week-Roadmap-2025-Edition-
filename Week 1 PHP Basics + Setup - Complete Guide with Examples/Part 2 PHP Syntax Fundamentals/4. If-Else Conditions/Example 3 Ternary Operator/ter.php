<?php
$age = 20;
$status = ($age >= 18) ? "Adult" : "Minor";
echo "Status: $status";

// Null coalescing operator (PHP 7+)
$username = $_GET['user'] ?? 'Guest';
echo "Welcome, $username!";
?>