<?php

include "database/db.php";

$users = [
    ["Warden", "warden@oakwood.com", "Oakwood@123", "warden"],
    ["Ali Ahmed", "student@oakwood.com", "Oakwood@123", "student"],
    ["Ahmed Khan", "parent@oakwood.com", "Oakwood@123", "parent"]
];

$sql = "INSERT INTO users (name, email, password, role)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

foreach ($users as $user) {

    $name = $user[0];
    $email = $user[1];
    $password = password_hash($user[2], PASSWORD_DEFAULT);
    $role = $user[3];

    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt->execute()) {
        echo $name . " Account Created!<br>";
    } else {
        echo $email . " already exists or an error occurred.<br>";
    }
}

$stmt->close();
$conn->close();

?>