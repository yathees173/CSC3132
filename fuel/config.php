<?php
define('HOST', 'localhost');
define('ROOT', 'root');
define('PWD', '');
define('DBMS', 'csc3132final2023');

$con=mysqli_connect(HOST,ROOT,PWD,DBMS);

if($con){/*echo "Connected";*/}
else{die("Error".mysqli.connect.error());}
?>