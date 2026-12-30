<?php

session_start();

include "database/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    // Prepared Statement
    $sql = "SELECT * FROM users WHERE email = ? AND role = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ss", $email, $role);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Verify Password
        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] == "warden") {

                header("Location: warden_dashboard.php");
                exit();

            } elseif ($user["role"] == "student") {

                header("Location: student_dashboard.php");
                exit();

            } elseif ($user["role"] == "parent") {

                header("Location: parent_dashboard.php");
                exit();

            }

        } else {

            echo "Incorrect Password!";

        }

    } else {

        echo "User Not Found!";

    }

    $stmt->close();
    $conn->close();

}

?>