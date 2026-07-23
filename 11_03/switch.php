
<html>
    <head></head>

    <body>
    <?php
        $favcolor="red";

        switch($favcolor){
            case "red":
                echo "Your favourit color is red!"; 
                break;
            case "blue":
                echo "Your favourit color is blue!"; 
                break;
            case "green":
                echo "Your favourit color is green!"; 
                break;
            default:
                echo "Your favourit color is neither red,blue or green!";
            }
    ?>

    <br><br>

    <?php
        $i=1;
        while($i<=5){
            echo "Number: $i </br>";
            $i++;
        }
    ?>

    <br><br>

    <?php
        $i=1;
        do{
            echo "Number: $i </br>";
            $i++;
        }while($i<=5 && $i>1);
    ?>

    <br><br>

    <?php
        for($i=0;$i<=10; $i++){
            echo "The number is: $i <br>";
        }
    ?>

    <br><br>

    <?php
        $person=array("Nimal","sunil","Amal");
        foreach ($person as $value){
            echo "$value <br>";
        }
    ?>

    <br>

    <?php
        $person=array("Nimal","sunil","Amal");
        foreach ($person as $i => $value){
            echo "$i => ";
            echo "$value <br>";
        }
    ?>

    <br><br>

    <?php
        $x='He is \'beautiful\'.';
        echo "$x <br>";
        $x="He is \"beautiful\".<br>";
        echo $x;
        $x="Price is \$240";
        echo "$x <br>";
        $x="He is\nbeautiful.";
        echo "$x <br>";
        $x="He is \"beautiful\".";
        echo $x;
        
    ?>

    <br><br>

    <?php
        function writemsg(){
            echo "Hello PHP!";
        }

        writemsg();
    ?>
    
    <br><br>

    <?php
        function setMarks($minMark=50){
            echo "The Mark is : $minMark <br>";
        }

        setMarks(95);
        setMarks();
        setMarks(80);
    ?>

    <br><br>

    <?php
        function myTest(){
            $x=5;
            echo "<p>Variable x inside function is: $x</p>";
        }
        myTest();
        echo "<p>Variable x outside function is: $p</p>";
    ?>

    <?php
        $x=5;
        function myTest1(){
           echo "<p>Variable x inside function is: $x</p>";
        }
        myTest1();
        echo "<p>Variable x outside function is: $x</p>";
    ?>

    <?php
        $x=5;
        $y=10;

        function myTest2(){
            global $x,$y;
            $y-$x+$y;
        }
        myTest2();
        echo $y;
    ?>

    <br><br>

    <?php
        function myTest3(){
            static $x=0;
            echo "$x <br>";
            $x++;
        }
        myTest3();
        myTest3();
        myTest3();
    ?>


</body>
</html>

