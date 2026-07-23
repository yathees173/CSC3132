<?php

$conn = new mysqli("localhost", "root", "", "inventory_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['product_name'];
$category = $_POST['category'];
$price = $_POST['price'];

if (empty($name) || empty($category) || !is_numeric($price) || $price <= 0) {
    die("Invalid data. Please go back and check inputs.");
}

$sql = "INSERT INTO products (product_name, category, price)
        VALUES ('$name', '$category', '$price')";

if ($conn->query($sql)) {
    echo "Product added successfully.";
} else {
    echo "Error: " . $conn->error;
}


$conn->close();

?>
