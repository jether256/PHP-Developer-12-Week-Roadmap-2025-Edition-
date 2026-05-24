<?php
// Convert PHP array to JSON
$data = [
    "name" => "John Doe",
    "age" => 30,
    "skills" => ["PHP", "JavaScript", "MySQL"],
    "active" => true
];

$json = json_encode($data, JSON_PRETTY_PRINT);
echo $json;

// Save JSON to file
file_put_contents("user.json", $json);

// Read JSON from file
$json_from_file = file_get_contents("user.json");
$php_array = json_decode($json_from_file, true); // true = assoc array
print_r($php_array);

// Access JSON data
echo "Name: " . $php_array['name'] . "<br>";
echo "First skill: " . $php_array['skills'][0] . "<br>";
?>