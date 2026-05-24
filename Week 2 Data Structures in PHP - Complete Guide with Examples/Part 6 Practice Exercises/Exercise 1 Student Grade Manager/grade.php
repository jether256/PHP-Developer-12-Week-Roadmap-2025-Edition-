<?php
// Create a program that:
// 1. Stores student names and their grades for 3 subjects
// 2. Calculates average for each student
// 3. Finds the student with highest average
// 4. Lists students who failed (average < 60)

// Your code here...








$students = [
    "Alice" => ["Math" => 85, "English" => 90, "Science" => 88],
    "Bob" => ["Math" => 45, "English" => 60, "Science" => 55],
    "Charlie" => ["Math" => 92, "English" => 88, "Science" => 94]
];

$averages = [];
foreach ($students as $name => $grades) {
    $average = array_sum($grades) / count($grades);
    $averages[$name] = $average;
}

$top_student = array_keys($averages, max($averages))[0];
$failed = array_filter($averages, function($avg) { return $avg < 60; });

echo "Top student: $top_student (Average: {$averages[$top_student]})<br>";
echo "Failed students: " . implode(", ", array_keys($failed));
?>