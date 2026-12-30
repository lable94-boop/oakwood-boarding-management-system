<?php

include "database/db.php";

header("Content-Type: application/json");

// Prepared Statement
$sql = "SELECT fees.*, students.student_name
        FROM fees
        JOIN students ON fees.student_id = students.id";

$stmt = $conn->prepare($sql);

$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$stmt->close();
$conn->close();

?>