<?php

include "database/db.php";

header("Content-Type: application/json");

$sql = "SELECT attendance.id,
               students.student_name,
               attendance.attendance_date,
               attendance.status
        FROM attendance
        JOIN students ON attendance.student_id = students.id";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();

?>