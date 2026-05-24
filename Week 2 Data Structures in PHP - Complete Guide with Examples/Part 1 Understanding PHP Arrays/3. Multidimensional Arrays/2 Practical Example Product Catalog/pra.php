<?php
$products = [
    [
        "id" => 1,
        "name" => "Laptop",
        "price" => 999.99,
        "specs" => ["RAM" => "16GB", "Storage" => "512GB SSD"]
    ],
    [
        "id" => 2,
        "name" => "Mouse",
        "price" => 29.99,
        "specs" => ["Type" => "Wireless", "DPI" => "1600"]
    ],
    [
        "id" => 3,
        "name" => "Keyboard",
        "price" => 79.99,
        "specs" => ["Type" => "Mechanical", "Layout" => "US"]
    ]
];

// Display product catalog
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Specifications</th></tr>";

foreach ($products as $product) {
    echo "<tr>";
    echo "<td>{$product['id']}</td>";
    echo "<td>{$product['name']}</td>";
    echo "<td>\${$product['price']}</td>";
    echo "<td>";
    foreach ($product['specs'] as $key => $value) {
        echo "$key: $value<br>";
    }
    echo "</td>";
    echo "</tr>";
}
echo "</table>";
?>