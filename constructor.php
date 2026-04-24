<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constructor</title>
</head>
<body>
    <h1>Constructor</h1>
    <?php


class Employee {
   public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function work() {
        echo $this->name . " is working as an employee.<br>";
    }
}

class Manager extends Employee {
    public function work() {
        echo $this->name . " is doing a work.<br>";
    }
}
class Developer extends Employee {
    public function work() {
        echo $this->name . " is working as an employee.<br>";
    }
}


$emp1 = new Manager("Malaika");
$emp2 = new Developer("Eshaal");

$emp1->work();
$emp2->work();
?>
</body>
</html>