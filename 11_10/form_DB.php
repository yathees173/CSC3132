 <?php
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $servername = "localhost";
            $username = "root";
            $password = "";

           
            $conn = new mysqli($servername, $username, $password);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

         
            $sql = "CREATE DATABASE IF NOT EXISTS UNIVERSITY";
            $conn->query($sql);

          
            $conn->select_db("UNIVERSITY");

           
            $sql = "CREATE TABLE IF NOT EXISTS Student(
                Student_ID VARCHAR(30) NOT NULL PRIMARY KEY,
                Student_Name VARCHAR(30) NOT NULL,
                Age INT NOT NULL
            )";
            $conn->query($sql);

           
            $student_id = $_POST['student_id'];
            $student_name = $_POST['student_name'];
            $age = $_POST['age'];

            
            $sql = "INSERT INTO Student (Student_ID, Student_Name, Age) 
                    VALUES ('$student_id', '$student_name', $age)";

            if ($conn->query($sql) === TRUE) {
                echo "New student record added successfully!";
            } else {
                echo "Error: " . $conn->error;
            }

                
            $conn->close();


        }
    ?>

