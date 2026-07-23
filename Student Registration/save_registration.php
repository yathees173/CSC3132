<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$full_name = trim($_POST['full_name']);
$email     = trim($_POST['email']);
$course    = trim($_POST['course']);

if ($full_name == "" || $email == "" || $course == "") {
    echo "All fields are required.";
    exit;
}

$sql = "INSERT INTO registrations (full_name, email, course) VALUES ('$full_name', '$email', '$course')";
if (mysqli_query($conn, $sql)) {
    echo "Student registered successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>