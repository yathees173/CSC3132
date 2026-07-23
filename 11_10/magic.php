<html>
<head>
</head>
<body>
    <?php
        class Person{
            public $name=null;
            public $sex="m";
            private static $ObjectCount=0;

            function __construct($name,$sex){
                $this->name=$name;
                $this->sex=$sex;
                self::$ObjectCount++;
            }

            public function __call($m, $a){
                echo "The method  . $m . “ was called.<BR> The arguments  were as follows:<BR>";
                print_r($a);
            }

            public static function print_object_count(){
                echo "Number of objects instantiated-".self::$ObjectCount;
            }
        }

        $p1=new Person("Saman","m");
        $p2=new Person("Kamala","f");
        Person::print_object_count();

        $p1->print();
    ?>
</body>
</html>