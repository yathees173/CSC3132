<html>
<head>
</head>
<body>
    <?php
        $servername = "localhost";
        $username = "root";
        $password = "";

        $conn = new mysqli($servername, $username, $password);

        $sql = "CREATE DATABASE IF NOT EXISTS UNIVERSITY;";

        if ($conn->query($sql) === TRUE) {
            echo "UNIVERSITY Database created successfully<br>";
        } else {
            echo "Error creating database " . $conn->error . "<br>";
        }

        mysqli_select_db($conn, "UNIVERSITY");

        $sql = "CREATE TABLE IF NOT EXISTS Student(
            Student_ID VARCHAR(30) NOT NULL,
            Student_Name VARCHAR(30) NOT NULL,
            Age INT NOT NULL
        )";

        if ($conn->query($sql) === TRUE) {
            echo "Students Table created successfully<br>";
        } else {
            echo "Error creating table " . $conn->error . "<br>";
        }

        mysqli_query($conn, "INSERT INTO Student (Student_ID, Student_Name, Age) VALUES  
        ('2021/ASP/33', 'T.Yathees', 24)");
        mysqli_query($conn, "INSERT INTO Student (Student_ID, Student_Name, Age) VALUES  
        ('2021/ASP/33', 'T.Yathees', 24)");

        $conn->close();
    ?>
</body>
</html>
