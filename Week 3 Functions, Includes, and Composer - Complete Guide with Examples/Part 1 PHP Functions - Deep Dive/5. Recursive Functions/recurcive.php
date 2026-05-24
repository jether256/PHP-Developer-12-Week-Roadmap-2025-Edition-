<?php
// Factorial using recursion
function factorial(int $n): int {
    if ($n <= 1) {
        return 1;
    }
    return $n * factorial($n - 1);
}
echo "Factorial of 5: " . factorial(5) . "<br>"; // 120

// Directory traversal
function listFiles(string $dir, int $depth = 0) {
    $files = scandir($dir);
    $indent = str_repeat("--", $depth);
    
    foreach ($files as $file) {
        if ($file == "." || $file == "..") continue;
        
        $path = $dir . DIRECTORY_SEPARATOR . $file;
        echo $indent . $file;
        
        if (is_dir($path)) {
            echo " (directory)<br>";
            listFiles($path, $depth + 1);
        } else {
            echo "<br>";
        }
    }
}
// listFiles("/path/to/directory");

// Fibonacci sequence
function fibonacci(int $n): int {
    if ($n <= 1) {
        return $n;
    }
    return fibonacci($n - 1) + fibonacci($n - 2);
}
echo "Fibonacci(10): " . fibonacci(10) . "<br>"; // 55

// Warning: Recursion can be memory-intensive
// Use iterative solutions for deep recursion
?>