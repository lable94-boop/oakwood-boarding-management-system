<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "parent") {
    header("Location: login.php");
    exit();
}

include "database/db.php";

$parentName = $_SESSION["name"];

$sql = "SELECT student_name, age, student_class, hostel, room_id
        FROM students
        WHERE parent_name = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $parentName);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Parent Dashboard - Oakwood</title>
</head>

<body>

<h1>Oakwood Boarding Institute</h1>

<h2>Parent Dashboard</h2>

<p>
    Welcome,
    <?php echo htmlspecialchars($parentName); ?>!
</p>

<h3>Your Child's Information</h3>

<?php if ($result->num_rows > 0) { ?>

    <?php while ($student = $result->fetch_assoc()) { ?>

        <p>Student Name:
        <?php echo htmlspecialchars($student["student_name"]); ?></p>

        <p>Age:
        <?php echo htmlspecialchars($student["age"]); ?></p>

        <p>Class:
        <?php echo htmlspecialchars($student["student_class"]); ?></p>

        <p>Hostel:
        <?php echo htmlspecialchars($student["hostel"]); ?></p>

        <p>Room ID:
        <?php echo htmlspecialchars($student["room_id"] ?? "Not Assigned"); ?></p>

        <hr>

    <?php } ?>

<?php } else { ?>

    <p>No student record found for this parent.</p>

<?php } ?>

<br><br>
<a href="logout.php">Logout</a>
</body>
</html>