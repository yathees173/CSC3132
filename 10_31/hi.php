<html>
<body>
    <h1>Hello World!</h1>

<?php

$a=25;
$b=23.98;
$c='D';
$d="yathees";

echo"<h2>My first web page</h2>";

echo $a."<br>";
var_dump($a);
echo $b."<br>";
echo $c."<br>";
echo"<br>";
echo $d."<br>";

$name="Yathees";
echo("My name is ".$name." and I'm teach entusisast.");

$subject1="Maths";
$subject2="Science";
$subject3="English";
$marks1=90;
$marks2=80;
$marks3=70;

echo"<br>";
echo '$marks1';

echo"<br>";
echo "$marks1";

echo'<table border="1">
    <tr>
        <th>Subject</th>
        <th>Marks</th>
    </tr>
    <tr>
        <td>'.$subject1.'</td>
        <td>'.$marks1.'</td>
    </tr>
    <tr>
        <td>'.$subject2.'ce</td>
        <td>'.$marks2.'</td>
    </tr>
    <tr>
        <td>'.$subject3.'</td>
        <td>'.$marks3.'</td>
    </tr>
</table>'

?>

<br>

<table border="1">
    <tr>
        <th>Subject</th>
        <th>Marks</th>
    </tr>
    <tr>
        <td><?php echo $subject1;?></td>
        <td><?php echo $marks1;?></td>
    </tr>
    <tr>
        <td><?php echo $subject2;?></td>
        <td><?php echo $marks2;?></td>
    </tr>
    <tr>
        <td><?php echo $subject3;?></td>
        <td><?php echo $marks3;?></td>
    </tr>
</table>

<!--array-->
<?php
$arr=[3,6,9];
var_dump($arr);
echo "<br>";

$arr1=array("apple","graps",12);
var_dump($arr1);
echo "<br>";

print_r($arr);  //can't use 'echo' to print the arrays
?>

<br><br><br>

<!--if condition-->
<?php
$marks = 85; 

if ($marks >= 75) {
    echo "Grade: A";
} elseif ($marks >= 65) {
    echo "Grade: B";
} elseif ($marks >= 55) {
    echo "Grade: C";
} elseif ($marks >= 45) {
    echo "Grade: D";
} else {
    echo "Grade: F";
}
?>

</body>
</html>