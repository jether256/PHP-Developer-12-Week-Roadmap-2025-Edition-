<?php
// 1. Simple file read (entire file)
$content = file_get_contents("data.txt");
echo $content;

// 2. Simple file write
file_put_contents("output.txt", "Hello PHP!");

// 3. Read file line by line
$file = fopen("data.txt", "r");
if ($file) {
    while (($line = fgets($file)) !== false) {
        echo $line . "<br>";
    }
    fclose($file);
}

// 4. Write line by line
$file = fopen("log.txt", "a"); // 'a' for append
fwrite($file, "New log entry\n");
fclose($file);

// 5. Read CSV file
if (($handle = fopen("data.csv", "r")) !== false) {
    while (($data = fgetcsv($handle, 1000, ",")) !== false) {
        print_r($data);
    }
    fclose($handle);
}

// 6. Write CSV file
$data = [
    ["Name", "Age", "City"],
    ["John", 25, "NYC"],
    ["Alice", 30, "LA"]
];

$file = fopen("output.csv", "w");
foreach ($data as $row) {
    fputcsv($file, $row);
}
fclose($file);
?>