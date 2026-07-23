<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Log In</title>
</head>
<body>
<fieldset style=" align:left;width:25%;">
<h1>Log In</h1>
<hr>
<h3>Welcome</h3>
<hr>
<form method='POST' action='login.php'>
<table>
	<tr>
	<th>User Name : </th>
	<th><input type='text' name='usr'></th>
	</tr>
	<tr>
	<th>Password : </th>
	<th><input type='password' name='pwd'></th>
	</tr>
	<tr align='right'><th></th><th><input type='submit' value='login' name='login'></th></tr>
</table>
</form>	
</fieldset>
</body>
</html>
<?php
require_once "config.php";
require_once "fun.php";

if($_SERVER['REQUEST_METHOD']=='POST'){
$usr=$_POST['usr'];
$pwd=$_POST['pwd'];

$query="select * from logintb where username='$usr' and password='$pwd';";
$result=executeQuery($con,$query);
if($result){
	if(mysqli_num_rows($result)==1){
		session_start();
		$_SESSION['user']=$usr;
		header('location:welcome.php');
	}
}
else{
	echo 'User name and password was wrong';
}

}
?>