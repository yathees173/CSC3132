<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Home</title>
</head>
<body>
<fieldset style=" align:left;width:25%;">
<h1>Add New Vechile</h1>
<hr>
<h3>Welcome <?php session_start();echo $_SESSION['user']; ?> <a href=logout.php>logout here!</a></h3>
<hr>
<a href="home.php">Add vechile page</a><br>
<a href="fuel.php">Fuel Page</a>
</fieldset>
</body>
</html>