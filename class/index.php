
<?php

require_once "Student.php";

$student = new Student("Philipo", "Software Engineering", 85);

$student->displayDetails();

echo PHP_EOL;

// Update student marks
$student->setMarks(65);

echo "After updating marks:" . PHP_EOL;

$student->displayDetails();
