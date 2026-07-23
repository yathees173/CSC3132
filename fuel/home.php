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
<form method='POST' action='home.php'>
<table>
	<tr>
	<th>Vechile Number : </th>
	<th><input type='text' name='vn'></th>
	</tr>
	<tr>
	<th>Owner Name : </th>
	<th><input type='text' name='on'></th>
	</tr>
	<tr>
	<th>Vechile type : </th>
	<th><select name='vt'>
		<option value="">select a type</option>
		<?php 
			$query="select * from vehicle_types";
			require_once "config.php";
			require_once "fun.php";
			$arr=getArray($con,$query);
			foreach ($arr as $key => $value) {
				echo "<option value=".$value['Type'].">".$value['Type']."</option>";
			}
		?>
	</select></th>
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
$on=$_POST['on'];
$vt=$_POST['vt'];

$bvn=emptyCheak($vn,"Please provide the Vechle Number !");
$bon=emptyCheak($on,"Please provide the Name !");
$bvt=emptyCheak($vt,"Please Select the type !");
if($vn && $on && $vt){
$query="INSERT INTO vehicle_info (`vehicle_no`, `vehicle_type`, `Owner`) VALUES ('".$vn."','".$vt."','".$on."');";
if(executeQuery($con,$query)){
	echo "Added successfully";
	header('location:fuel.php');
}
else{
	echo "Added not successfully";
}
}
echo "</fieldset>";
}
?>