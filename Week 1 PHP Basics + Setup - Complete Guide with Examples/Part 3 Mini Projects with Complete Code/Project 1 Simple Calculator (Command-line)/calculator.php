<?php
echo "=== Simple Calculator ===\n";
echo "1. Addition\n";
echo "2. Subtraction\n";
echo "3. Multiplication\n";
echo "4. Division\n";
echo "Choose operation (1-4): ";

$choice = (int)trim(fgets(STDIN));

echo "Enter first number: ";
$num1 = (float)trim(fgets(STDIN));

echo "Enter second number: ";
$num2 = (float)trim(fgets(STDIN));

switch ($choice) {
    case 1:
        $result = $num1 + $num2;
        $operation = "+";
        break;
    case 2:
        $result = $num1 - $num2;
        $operation = "-";
        break;
    case 3:
        $result = $num1 * $num2;
        $operation = "*";
        break;
    case 4:
        if ($num2 == 0) {
            echo "Error: Division by zero!\n";
            exit;
        }
        $result = $num1 / $num2;
        $operation = "/";
        break;
    default:
        echo "Invalid choice!\n";
        exit;
}

echo "\nResult: $num1 $operation $num2 = $result\n";
?>