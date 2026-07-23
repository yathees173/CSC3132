<html>
<head></head>

<body>
    <?php
        define("UCSC", "University of Colombo School of Computing");
        echo("defined? ".defined("UCSC"));

        echo ("<br>"); 

        $result='';
        defined("UCSC")? $result='Yes':$result='No';
        echo $result;
    ?>

    <hr>

    <?php
        $name=array("Yathees","Thokirshan","Sajith","Mithurshan");
        print_r($name); // printing function

        echo("<br>");

        foreach($name as $value){
            echo("$value<br>");
        }

        echo("<br><br>");

        array_push($name,"Vithurshan","Supan");
         foreach($name as $value){
            echo("$value<br>");
        }

        echo("<br><br>");

        array_pop($name);
         foreach($name as $value){
            echo("$value<br>");
        }

        echo("<br><br>");

        array_splice($name,2,0,"Harishman");
        print_r($name);

    ?>

    <hr>
    <!--Array of Array-->
    <?php
        $a=array("males" => array("a"=>"Nimal","b"=>"Amara","c"=>"Kamal"),
        "females"=>array("a"=>"kumari","b"=>"Nirmala","c"=>"Kamala"),
        "fees"=>array(2500,1500,500));
        print_r($a);
        echo("<br>");
        echo $a["females"]["b"];
        echo("<br><br>");
    ?>

        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Males</th>
                <th>Females</th>
                <th>Fees</th>
            </tr>

            <tr>
                <td><?php echo $a["males"]["a"]; ?></td>
                <td><?php echo $a["females"]["a"]; ?></td>
                <td><?php echo $a["fees"][0]; ?></td>
            </tr>

            <tr>
                <td><?php echo $a["males"]["b"]; ?></td>
                <td><?php echo $a["females"]["b"]; ?></td>
                <td><?php echo $a["fees"][1]; ?></td>
            </tr>

            <tr>
                <td><?php echo $a["males"]["c"]; ?></td>
                <td><?php echo $a["females"]["c"]; ?></td>
                <td><?php echo $a["fees"][2]; ?></td>
            </tr>
        </table

    
</body>
</html>