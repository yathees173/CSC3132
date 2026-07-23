<html>
<head>
    <title>Add New Product</title>
    <style>
        
        body {
            font-family: Arial;
            background: #77bae7;
        }
        .container {
            width: 350px;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            font-weight: bold;
            font-size: 24px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        button {
            width: 50%;
            padding: 10px;
            background: #2b7cff;
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: 15px;
            border-radius: 10px;
            margin: 0px auto;
            display: block;

        }
    </style>
</head>

<body>

<div class="container">
    <h2>Add New Product</h2>

    <form id="productForm" method="POST" action="save_product.php" onsubmit="return validationform()">
        <input type="text" name="product_name" id="product_name" placeholder="Product Name">

        <input type="text" name="category" id="category" placeholder="Category">

        <input type="number" name="price" id="price" placeholder="Price">

        <button type="submit">Add Product</button>
    </form>
</div>

<script>
    function validationform() {

        let name = document.getElementById("product_name").value.trim();
        let category = document.getElementById("category").value.trim();
        let price = parseFloat(document.getElementById("price").value);

        if (name === "" || category === "" || isNaN(price) || price <= 0) {
            alert("All fields are required and price must be valid.");
            return false;
        } 
        
        return true;
    }
</script>

</body>
</html>
