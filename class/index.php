<?php

require_once "Student.php";

$student = new Student(
    "Philipo",
    "Software Engineering"
);

echo $student->introduce();