<?php
// Strict typing mode (optional)
declare(strict_types=1);

function calculateArea(float $length, float $width): float {
    return $length * $width;
}

function isAdult(int $age): bool {
    return $age >= 18;
}

$area = calculateArea(5.5, 3.2);
echo "Area: $area<br>";

$status = isAdult(20);
echo "Is adult: " . ($status ? 'Yes' : 'No') . "<br>";
?>