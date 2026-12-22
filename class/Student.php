
<?php

class Student {
    private $name;
    private $course;
    private $marks;

    public function __construct($name, $course, $marks) {
        $this->name = $name;
        $this->course = $course;
        $this->marks = $marks;
    }

    // Getters
    public function getName() {
        return $this->name;
    }

    public function getCourse() {
        return $this->course;
    }

    public function getMarks() {
        return $this->marks;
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

    public function setMarks($marks) {
        if (is_numeric($marks) && $marks >= 0 && $marks <= 100) {
            $this->marks = $marks;
        }
    }

    // Calculate grade
    public function calculateGrade() {
        if ($this->marks >= 70) {
            return "A";
        } elseif ($this->marks >= 60) {
            return "B";
        } elseif ($this->marks >= 50) {
            return "C";
        } elseif ($this->marks >= 40) {
            return "D";
        } else {
            return "F";
        }
    }

    // Display student details
    public function displayDetails() {
        echo "Student Name: " . $this->name . PHP_EOL;
        echo "Course: " . $this->course . PHP_EOL;
        echo "Marks: " . $this->marks . PHP_EOL;
        echo "Grade: " . $this->calculateGrade() . PHP_EOL;
    }
}
