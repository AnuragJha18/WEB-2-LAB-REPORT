<?php
class Student {
    public $rollno;
    public $name;
    public $course;
    public $marks;

    public function display() {
        echo "Roll: $this->rollno | Name: $this->name | Course: $this->course | Marks: $this->marks";
    }
}

$st = new Student();
$st->rollno = 101;
$st->name = "Aarav";
$st->course = "BIM";
$st->marks = 86;
$st->display();
?>
