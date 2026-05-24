<?php
$student = [
    "name" => "Alice Smith",
    "grade" => "A",
    "gpa" => 3.8,
    "courses" => ["Math", "Physics", "CS"]
];

// Access by key
echo "Student name: " . $student["name"] . "<br>";
echo "GPA: " . $student["gpa"] . "<br>";

// Check if key exists
if (isset($student["grade"])) {
    echo "Grade: " . $student["grade"] . "<br>";
}

// Loop through associative array
foreach ($student as $key => $value) {
    if (is_array($value)) {
        echo "$key: " . implode(", ", $value) . "<br>";
    } else {
        echo "$key: $value<br>";
    }
}
?>