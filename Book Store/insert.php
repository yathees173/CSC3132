<?php
$servername = "localhost";
$username = "root";
$password = "";

$connection = mysqli_connect("localhost", "root", "", "book_store");

$title = $_POST['title'];
$author = $_POST['author'];
$price = $_POST['price'];
$category = $_POST['category'];

echo "Book details received<br>";

$sql = "INSERT INTO books (title, author, price, category) 
        VALUES ('$title', '$author', '$price', '$category')";

mysqli_query($connection, $sql);

mysqli_close($connection);
?>
