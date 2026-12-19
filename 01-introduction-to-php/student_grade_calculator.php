<?php

$name = readline("Enter your name: ");
$marks = readline("Enter your marks: ");

$marks = (float)$marks; // Convert marks to float for comparison
var_dump(is_numeric($marks)); // Check if marks is numeric
if (!is_numeric($marks)) {
    $grade = "incorrect marks";
} elseif ($marks >= 70 && $marks <= 100) {
    $grade = "A";
} elseif ($marks >= 60 && $marks < 70) {
    $grade = "B";
} elseif ($marks >= 50 && $marks < 60) {
    $grade = "C";
} elseif ($marks >= 40 && $marks < 50) {
    $grade = "D";
}elseif ($marks >= 0 && $marks < 40){
    $grade = "F";
}
 else {
    $grade = "incorrect marks";
}
echo "Hello, $name!\n";
echo "Your grade is: $grade\n";

?>