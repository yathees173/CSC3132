<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Document</title>
</head>
<body>
    <form method="post" action="form_DB.php">
        Student ID: <input type="text" name="student_id" required><br><br>
        Student Name: <input type="text" name="student_name" required><br><br>
        Age: <input type="number" name="age" required><br><br>
        <input type="submit" value="Submit">
    </form>

<table border=1">
    <tr>
        <th>Student ID</th>
        <th>Student Name</th>
        <th>Age</th>
    </tr>

     <?php
   $conn = new mysqli("localhost","root","","university");
    $result = $conn->query("SELECT * FROM Student");
       
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["Student_ID"] . "</td>";
            echo "<td>" . $row["Student_Name"] . "</td>";
            echo "<td>" . $row["Age"] . "</td>";
            echo "</tr>";
            echo "<br>";
        }

        echo "</table>";
    ?>
</table>

</body>
</html>