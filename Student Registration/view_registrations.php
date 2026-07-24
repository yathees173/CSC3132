<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM registrations ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Registered Students</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2 style="text-align:center;color:#003366;">Registered Students</h2>
  <div style="max-width:600px;margin:auto;">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <table border="1" width="100%" cellpadding="8" cellspacing="0">
        <tr style="background-color:#0066cc;color:white;">
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Course</th>
          <th>Date</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p>No students registered yet.</p>
    <?php endif; ?>
  </div>
  <br>
  <button onclick="window.location.href='index.html'">Back</button>
</body>
</html>
<?php mysqli_close($conn); ?>
