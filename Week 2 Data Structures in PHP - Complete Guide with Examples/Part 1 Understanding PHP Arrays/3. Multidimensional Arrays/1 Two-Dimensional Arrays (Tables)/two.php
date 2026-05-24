<?php
// A matrix (3x3)
$matrix = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

echo "Center element: " . $matrix[1][1] . "<br>"; // 5

// Student grades table
$grades = [
    "Math" => ["Alice" => 95, "Bob" => 87, "Charlie" => 92],
    "Physics" => ["Alice" => 88, "Bob" => 91, "Charlie" => 85],
    "English" => ["Alice" => 92, "Bob" => 84, "Charlie" => 89]
];

// Display Alice's Math grade
echo "Alice's Math grade: " . $grades["Math"]["Alice"] . "<br>";

// Display all grades
foreach ($grades as $subject => $students) {
    echo "<h4>$subject</h4>";
    foreach ($students as $student => $score) {
        echo "$student: $score<br>";
    }
}
?>