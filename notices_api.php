<?php

include "database/db.php";

header("Content-Type: application/json");

$sql = "SELECT * FROM notices ORDER BY id DESC";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();

?>