<?php

$conn = new mysqli("localhost", "root", "", "inventory_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$result = $conn->query("SELECT * FROM products");

?>
<!DOCTYPE html>
<html>
<head>
    <title>All Products</title>
    <style>
        table {
            width: 80%;
            margin: 40px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #333;
            text-align: center;
        }
        th {
            background: #2b7cff;
            color: white;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Product List</h2>

<?php

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Added Date</th>
          </tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['product_name']."</td>
                <td>".$row['category']."</td>
                <td>".$row['price']."</td>
                <td>".$row['created_at']."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No products available.</p>";
}

$conn->close();
?>

</body>
</html>
