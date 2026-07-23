<html>
<head>
</head>
<body>
    <?php
class Person {
    public $name = null;
    public $sex = "m";
    public $dob;

    private $bank_account_no;

    // Proper constructor
    function __construct($name, $sex, $dob, $acc) { //double underscore __
        $this->name = $name;
        $this->sex = $sex;
        $this->dob = new DateTime($dob); // $dob should be in "YYYY-MM-DD"
        $this->bank_account_no = $acc;
    }

    public function print_age($toDate) {
        // $toDate should be in "YYYY-MM-DD"
        $interval = $this->dob->diff(new DateTime($toDate));
        echo "Years: " . $interval->y . 
             " <br> Months: " . $interval->m . 
             " <br> Days: " . $interval->d;
    }
}

// Example usage
$p1 = new Person("Saman", "m", "1960-11-23", "123456");
$p1->print_age("2015-02-06");
?>
</body>
</html>
    
