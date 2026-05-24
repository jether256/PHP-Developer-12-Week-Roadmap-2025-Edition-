<?php
// PHP 7+ type declarations
declare(strict_types=1); // Enables strict typing

function calculateArea(float $length, float $width): float {
    return $length * $width;
}

function formatName(string $firstName, string $lastName): string {
    return ucfirst($firstName) . " " . ucfirst($lastName);
}

function isEligible(int $age): bool {
    return $age >= 18;
}

// Array type hint
function sumArray(array $numbers): int {
    return array_sum($numbers);
}

// Nullable types (PHP 7.1+)
function findUser(?int $id): ?string {
    if ($id === null) {
        return null;
    }
    return "User $id";
}

// Mixed type (PHP 8+)
function debug(mixed $value): void {
    var_dump($value);
}

// Union types (PHP 8+)
function formatValue(int|float|string $value): string {
    return (string)$value;
}

// Examples
$area = calculateArea(5.5, 3.2); // Works
// calculateArea(5, "3"); // Error in strict mode
echo "Area: $area<br>";

$name = formatName("john", "doe");
echo "Name: $name<br>";

$eligible = isEligible(20);
echo "Eligible: " . ($eligible ? 'Yes' : 'No') . "<br>";
?>