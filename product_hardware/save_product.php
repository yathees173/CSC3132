<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "hardware_store";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$product_name = trim($_POST['product_name']);
$category = trim($_POST['category']);
$price = trim($_POST['price']);

if (empty($product_name) || empty($category) || empty($price) || !is_numeric($price) || $price <= 0) {
    die("All fields are required and price must be greater than 0.");
}

$stmt = $conn->prepare("INSERT INTO products (product_name, category, price) VALUES (?, ?, ?)");
$stmt->bind_param("ssd", $product_name, $category, $price);

if ($stmt->execute()) {
    echo "Product added successfully.";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
