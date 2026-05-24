<?php
// Advanced string operations
$email = "user@example.com";

// Get username (everything before @)
$username = substr($email, 0, strpos($email, "@"));
echo "Username: $username<br>"; // user

// Get domain (everything after @)
$domain = substr($email, strpos($email, "@") + 1);
echo "Domain: $domain<br>"; // example.com

// Check string starts/ends with (PHP 8+)
$filename = "document.pdf";
if (str_starts_with($filename, "doc")) {
    echo "Starts with 'doc'<br>";
}
if (str_ends_with($filename, ".pdf")) {
    echo "PDF file<br>";
}

// String contains (PHP 8+)
if (str_contains($filename, "ment")) {
    echo "Contains 'ment'<br>";
}
?>