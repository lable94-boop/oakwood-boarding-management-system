<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {
    header("Location: login.php");
    exit();
}

include "database/db.php";

$userId = $_SESSION["user_id"];

$sql = "SELECT students.student_name,
               students.student_class,
               rooms.room_number,
               hostels.hostel_name
        FROM users
        LEFT JOIN students ON users.name = students.student_name
        LEFT JOIN rooms ON students.room_id = rooms.id
        LEFT JOIN hostels ON rooms.hostel_id = hostels.id
        WHERE users.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
</head>

<body>

<h1>Oakwood Student Dashboard</h1>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h2>

<?php if ($student) { ?>

    <p>Student Name: <?php echo htmlspecialchars($student["student_name"] ?? "Not Available"); ?></p>

    <p>Class: <?php echo htmlspecialchars($student["student_class"] ?? "Not Available"); ?></p>

    <p>Hostel: <?php echo htmlspecialchars($student["hostel_name"] ?? "Not Assigned"); ?></p>

    <p>Room: <?php echo htmlspecialchars($student["room_number"] ?? "Not Assigned"); ?></p>

<?php } else { ?>

    <p>Student record not found.</p>

<?php } ?>

<br><br>
<a href="logout.php">Logout</a>
</body>
</html>