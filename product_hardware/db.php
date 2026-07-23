
<?php
    $servername = "localhost";
    $username = "root";
    $password = ""; 

    $conn = new mysqli($servername, $username, $password);

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }
    echo "Success. Connected to database </br>";

    $sql= "CREATE DATABASE IF NOT EXISTS hardware_store";
    
    if($conn->query($sql) === TRUE){
        echo "Database cretaed successfully </br>";
    }else{
        echo "Error creatiing table:".$conn->error;
    }

    mysqli_select_db($conn,"hardware_store");

    $sql= "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(120) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";
    
    if($conn->query($sql) === TRUE){
        echo "Students Table cretaed successfully</br>";
    }else{
        echo "Error creatiing table:".$conn->error;
    }

    $conn->close();
?>
