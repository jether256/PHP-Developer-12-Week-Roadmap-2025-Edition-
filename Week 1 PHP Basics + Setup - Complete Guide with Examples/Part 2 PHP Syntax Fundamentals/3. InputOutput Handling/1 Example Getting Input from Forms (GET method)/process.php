<?php
// Check if parameters exist
if (isset($_GET['username']) && isset($_GET['age'])) {
    $name = $_GET['username'];
    $age = $_GET['age'];
    
    echo "<h2>Form Data Received</h2>";
    echo "Name: " . htmlspecialchars($name) . "<br>";  // htmlspecialchars prevents XSS
    echo "Age: " . (int)$age . "<br>";
} else {
    echo "Please fill out the form!";
}
?>