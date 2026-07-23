
<html>
    <head></head>
    <body>
    <?php
           $customerName="Yathees";
    $card=array(120,80,60,40);

    $total=0;
    foreach($card as $value){
        $total=$total+$value;
    }

    echo "Total = $total<br>";

    if($total>=250){
        $discountRate=20;
        calculateFinalPrice($total, $discountRate);
    }
    else if($total>=150 && $total<=249){
        $discountRate=10;
         calculateFinalPrice($total, $discountRate);
    }
    else{
        $discountRate=0;
         calculateFinalPrice($total, $discountRate);
    }

    function calculateFinalPrice($total, $discountRate=0){
        $finalValue=((100-$discountRate)/100)*$total;
        echo"After discount price is $finalValue";
    }

    ?>
 
    </body>
</html>