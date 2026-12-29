//Justina Asiedu

// 22471287

//q1-encapsulation


<?php

require_once "StudentRecord.php";

echo "<h1>STUDENT RECORD SYSTEM</h1>";

try {

    // Create student record
    $student = new StudentRecord("12345678", "John Mensah");

    echo "<h2>Student Information</h2>";

    echo "Student ID: " . $student->studentId . "<br>";
    echo "Student Name: " . $student->getName() . "<br>";

    // Add valid scores
    echo "<h2>Adding Course Scores</h2>";

    echo "DCIT 201: ";
    var_dump($student->addScore("DCIT 201", 85.0));
    echo "<br>";

    echo "DCIT 203: ";
    var_dump($student->addScore("DCIT 203", 77.0));
    echo "<br>";

    echo "DCIT 205: ";
    var_dump($student->addScore("DCIT 205", 72.0));
    echo "<br>";

    echo "DCIT 207: ";
    var_dump($student->addScore("DCIT 207", 65.0));
    echo "<br>";

    // Test score above 100
    echo "<h2>Testing Invalid Scores</h2>";

    echo "Score above 100: ";
    var_dump($student->addScore("DCIT 209", 120.0));
    echo "<br>";

    // Test duplicate course
    echo "Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90.0));
    echo "<br>";

    // Test badly formatted course code
    echo "Invalid course code: ";
    var_dump($student->addScore("dcit 210", 80.0));
    echo "<br>";

    // Display course information
    echo "<h2>Course Information</h2>";

    echo "Total courses: " . $student->getCourseCount() . "<br>";

    echo "Average score: " . $student->getAverage() . "<br>";

    // Display grades
    echo "<h2>Student Grades</h2>";

    $courses = ["DCIT 201", "DCIT 203", "DCIT 205", "DCIT 207"];

    foreach ($courses as $course) {
        echo $course . " - ";
        echo $student->getScore($course) . " - ";
        echo $student->getGrade($course) . "<br>";
    }

    // Test a course that does not exist
    echo "<br>Missing course grade: ";
    echo $student->getGrade("DCIT 299");

    // Test empty name exception
    echo "<h2>Testing Empty Name</h2>";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "<br>";
    }

    // Test accessing private scores
    echo "<h2>Testing Private Property</h2>";

    try {
        var_dump($student->scores);
    } catch (Error $e) {
        echo "Error: Cannot access private scores property.<br>";
    }

    // Test changing readonly student ID
    echo "<h2>Testing Readonly Property</h2>";

    try {
        $student->studentId = "87654321";
    } catch (Error $e) {
        echo "Error: Cannot modify readonly student ID.<br>";
    }

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage();

}