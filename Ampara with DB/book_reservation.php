<!DOCTYPE html>
<html>
<head>
    <title>Book Reservation Request</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<h2>Book Reservation Request</h2>

<form method="post" action="book_reservation.php" onsubmit="return validateForm();">
    <table>
        <tr>
            <td>Full Name:</td>
            <td><input type="text" name="full_name" id="full_name"></td>
        </tr>
        <tr>
            <td>Membership Number:</td>
            <td><input type="text" name="membership_no" id="membership_no"></td>
        </tr>
        <tr>
            <td>Email Address:</td>
            <td><input type="text" name="email" id="email"></td>
        </tr>
        <tr>
            <td>Preferred Pickup Date:</td>
            <td><input type="date" name="pick_date" id="pick_date"></td>
        </tr>
        <tr>
            <td>Book Category:</td>
            <td>
                <select name="category" id="category">
                    <option value="">--Select--</option>
                    <option value="Fiction">Fiction</option>
                    <option value="Non-Fiction">Non-Fiction</option>
                    <option value="Reference">Reference</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button type="submit" name="submit">Submit</button>
            </td>
        </tr>
    </table>
</form>

</body>
</html>

<?php
if (isset($_POST['submit'])) {

    $conn = mysqli_connect("localhost", "root", "", "library");

    $name = $_POST['full_name'];
    $mem = $_POST['membership_no'];
    $email = $_POST['email'];
    $date = $_POST['pick_date'];
    $cat = $_POST['category'];

    $sql = "INSERT INTO reservations 
            (name, membership_no, email, pickup_date, category)
            VALUES ('$name','$mem','$email','$date','$cat')";

    mysqli_query($conn, $sql);

    echo "<h3>Reservation Successful!</h3>";
    echo "Name: $name <br>";
    echo "Category: $cat";
}
?>

