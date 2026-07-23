<?php
$conn = mysqli_connect("localhost", "root", "", "library");
$result = mysqli_query($conn, "SELECT * FROM reservations");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Reservations</title>
    <link rel="stylesheet" href="table.css">
    <script src="manage.js"></script>
</head>
<body>

<h2>Reservation List</h2>

<select onchange="filterCategory(this.value)">
    <option value="All">All</option>
    <option value="Fiction">Fiction</option>
    <option value="Non-Fiction">Non-Fiction</option>
    <option value="Reference">Reference</option>
</select>

<table border="1" id="resTable">
<tr>
    <th>Name</th>
    <th>Membership</th>
    <th>Email</th>
    <th>Date</th>
    <th>Category</th>
    <th>Delete</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['membership_no']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['pickup_date']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td>
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
