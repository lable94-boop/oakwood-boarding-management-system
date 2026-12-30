<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "warden") {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Warden Dashboard - Oakwood</title>
    <meta charset="UTF-8">
</head>

<body>

<h1>Oakwood Boarding Institute</h1>

<h2>Warden Dashboard</h2>

<p>
    Welcome,
    <?php echo htmlspecialchars($_SESSION["name"]); ?>!
</p>

<hr>

<h3>Management Options</h3>

<ul>
    <li>
        <a href="admin/rooms.php">Room Management</a>
    </li>

    <li>
        <a href="admin/assign_room.php">Assign Room to Student</a>
    </li>

    <li>
        <a href="admin/assigned_students.php">View Assigned Students</a>
    </li>
</ul>

<br><br>
<a href="logout.php">Logout</a>
</body>
</html>