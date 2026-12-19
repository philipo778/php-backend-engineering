<?php

$students = ["john", "juma", "jumanne", "joseph", "josephine", "jose", "josef", "josefa", "josefine", "josephina"];


$college = [
    "name" => "ABC College",
    "location" => "Nairobi",
    "students" => $students
];

echo "The students are: \n";
$studdentsCount = count($students);
for ($i = 0; $i < $studdentsCount; $i++) {
    echo $students[$i] . "\n";
}
echo "The college is: " . $college["name"] . " located in " . $college["location"] . "\n";
?>