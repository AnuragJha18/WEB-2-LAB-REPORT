<?php
class Person {
    public $name;
    public function __construct($name) { $this->name = $name; }
}

class Student extends Person {
    public $course = "BIM";
    public function info() { echo "Student: $this->name, Course: $this->course<br>"; }
}

class Teacher extends Person {
    public $subject = "Web Technology II";
    public function info() { echo "Teacher: $this->name, Subject: $this->subject<br>"; }
}

(new Student("Ram"))->info();
(new Teacher("Basanta"))->info();
?>
