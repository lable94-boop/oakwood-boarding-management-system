<?php
include "includes/header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $studentName = $_POST["student_name"];
    $studentAge = $_POST["student_age"];
    $studentClass = $_POST["student_class"];

    echo "<h1>Admission Form Submitted Successfully!</h1>";

    echo "<p>Student Name: " . htmlspecialchars($studentName) . "</p>";
    echo "<p>Student Age: " . htmlspecialchars($studentAge) . "</p>";
    echo "<p>Student Class: " . htmlspecialchars($studentClass) . "</p>";

} else {
    echo "Please submit the admission form first.";
}
include "includes/footer.php";
?>