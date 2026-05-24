<?php
$score = 85;

if ($score >= 90) {
    $grade = 'A';
} elseif ($score >= 80) {
    $grade = 'B';
} elseif ($score >= 70) {
    $grade = 'C';
} elseif ($score >= 60) {
    $grade = 'D';
} else {
    $grade = 'F';
}

echo "Score: $score<br>";
echo "Grade: $grade<br>";

// Switch statement alternative
switch ($grade) {
    case 'A':
        echo "Excellent!";
        break;
    case 'B':
        echo "Good job!";
        break;
    case 'C':
        echo "Fair work.";
        break;
    default:
        echo "Need improvement.";
}
?>