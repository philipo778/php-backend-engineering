<?php

class Student {
    public $name;
    public $course;

    public function __construct($name, $course) {
        $this->name = $name;
        $this->course = $course;
    }

    public function introduce() {
        return "My name is $this->name. I study $this->course.";
    }
}