<html>
<head>
</head>
<body>
    <?php
        $severname="localhost";
        $username="root";
        $password="";
        $dbname="myDB";

        $conn=new mysqli($severname, $username, $password, $dbname);

        if($conn->connect_error){
            die("Database connection failed: " . $conn->connect_error);
        }

        echo "Success. Connected to database";
    
        $sql="CREATE TABLE Student(
        First_Name VARCHAR(30) NOT NULL,
        Last_Name VARCHAR(30) NOT NULL,
        Age INT(5)
        )";

        if($conn->query($sql)=== TRUE){
            echo "Students Table created sucessfully";
        }
        else{
            echo "Error creating table " .$conn->error;
        }

        $conn->close();
    ?>
</body>
</html>