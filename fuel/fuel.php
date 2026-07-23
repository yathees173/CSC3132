<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Fuel App</title>
</head>
<body>
<fieldset style=" align:left;width:25%;">
<h1>Fuel App</h1>
<hr>
<h3>Welcome <?php session_start();echo $_SESSION['user']; ?> <a href=logout.php>logout here!</a></h3>
<hr>
<form method='POST' action='fuel.php'>
<table>
	<tr>
	<th>Vechile Number : </th>
	<th><input type='text' name='vn'></th>
	</tr>
	<tr>
	<th>Fuel : </th>
	<th><input type='number' name='fl'></th>
	</tr>
	<tr>
	</tr>
	<tr align='right'><th></th><th><input type='submit' value='ADD' name='add'></th></tr>
</table>
</form>	

</body>
</html>
<?php
require_once "config.php";
require_once "fun.php";
if($_SERVER['REQUEST_METHOD']=='POST'){

$vn=$_POST['vn'];
$fl=$_POST['fl'];


$bvn=emptyCheak($vn,"Please provide the Vechle Number !");
$bfl=emptyCheak($fl,"Please provide the fuel capacity !");


$query2="select * from fuel_log where vehicle_no='$vn';";
$result2=executeQuery($con,$query2);
$row=mysqli_fetch_row($result2);

if(date('Y-m-d')==$row[4]){
	$query3="update fuel_log set fuel_used=10 used_date=CURRENT_DATE next_date=date_add(CURRENT_DATE,INTERVAL 7 DAYS) where vehicle_no='$vn';";
	$result3=executeQuery($con,$query1);
}



if($row[2]>=$fl){
	$query1="update fuel_log set fuel_used=fuel_used-$fl where vehicle_no='$vn';";
	$result1=executeQuery($con,$query1);
	if($result1){
		if($row[2] == 0){
			echo "<p style=color:red;>Exceed the fuel limit !</p>";
		}
	}
}
else{
	echo "<p style=color:red;>you can fill on after $row[4]</p>";
}


echo "</fieldset>";
}
?>