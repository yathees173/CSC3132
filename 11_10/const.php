<html>
<head>
</head>
<body>
    <?php
        class Person{
            const office="UCSC";
            public $name=null;
            public $sex="m";

            function __construct($name,$sex){
                $this->name=$name;
                $this->sex=$sex;
            }

            public static function print_office(){
                echo "Office name -".self::office;
            }
        }
        Person::print_office();
    ?>
</body>
</html>