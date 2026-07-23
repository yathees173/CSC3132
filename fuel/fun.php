<?php

function executeQuery($con,$qur){
	$result=mysqli_query($con,$qur);
	return $result;
}

function getArray($con,$query){
	$result = mysqli_query($con,$query);
    $data = array();
    if (mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_all($result,MYSQLI_ASSOC);
    }
    return $data;
}
function emptyCheak($field,$msg){
	if(empty($_POST['$field'])){
		echo "<p style='color:red;'>".$msg."</p>";
		return false;
	}
	else{
		return true;
	}
}
function quotaCheck($con,$query,$qu){
	$result=executeQuery($con,$query);
	if(mysqli_num_rows($result)==1){
		$row=mysqli_fetch_row($result);
			echo $row; 
	}

}
?>
