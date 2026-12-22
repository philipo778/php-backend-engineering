
<?php

require_once "Student.php";

$student = new Student("Philipo", "Software Engineering");

// Update student information
$student->setName("John");
$student->setCourse("Computer Science");

// Display student details
$student->displayDetails();
