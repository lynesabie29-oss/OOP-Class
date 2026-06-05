<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My First OOP Class</title>
</head>
<body>


     <?php

class Student {
    public $name;
    public $course;

    public function introduce() {
        echo "Hello, my name is " . $this->name . ".<br>";
        echo "I am studying " . $this->course . ".<br><br>";
    }
}
$student1 = new Student();
$student1->name = "lyne";
$student1->course = "Web Development";

$student2 = new Student();
$student2->name = "Mary";
$student2->course = "UI/UX Design";

$student3 = new Student();
$student3->name = "David";
$student3->course = "WordPress Development";

// Call methods
$student1->introduce();
$student2->introduce();
$student3->introduce();



class Trainer {
    public $name;
    public $specialization;

    public function introduce() {
        echo "Hello, my name is " . $this->name . ".<br>";
        echo "I teach " . $this->specialization . ".<br><br>";
    }
}

$trainer1 = new Trainer();
$trainer1->name = "Denzel";
$trainer1->specialization = "PHP";

$trainer2 = new Trainer();
$trainer2->name = "Laura";
$trainer2->specialization = "JavaScript";

$trainer1->introduce();
$trainer2->introduce();


  ?>
</body>
</html>