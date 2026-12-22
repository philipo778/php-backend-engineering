
<?php

class Student {
    private $name;
    private $course;

    public function __construct($name, $course) {
        $this->name = $name;
        $this->course = $course;
    }

    // Getters
    public function getName() {
        return $this->name;
    }

    public function getCourse() {
        return $this->course;
    }

    // Setters
    public function setName($name) {
        if (!empty($name)) {
            $this->name = $name;
        }
    }

    public function setCourse($course) {
        if (!empty($course)) {
            $this->course = $course;
        }
    }

    // Display student details
    public function displayDetails() {
        echo "Student Name: " . $this->name . PHP_EOL;
        echo "Course: " . $this->course . PHP_EOL;
    }
}
