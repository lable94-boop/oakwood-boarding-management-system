<?php
include "../database/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $description = $_POST["description"];

    if (isset($_FILES["homework_file"]) &&
        $_FILES["homework_file"]["error"] == 0) {

        $file = $_FILES["homework_file"];

        if ($file["size"] <= 2 * 1024 * 1024) {

            $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

            if ($extension == "pdf") {

                $fileName = time() . "_" . basename($file["name"]);
                $destination = "../uploads/homework/" . $fileName;

                if (move_uploaded_file($file["tmp_name"], $destination)) {

                    $sql = "INSERT INTO homework (title, description, file_path)
                            VALUES (?, ?, ?)";

                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("sss", $title, $description, $fileName);

                    if ($stmt->execute()) {
                        $message = "Homework Uploaded Successfully!";
                    } else {
                        $message = "Database Error!";
                    }

                    $stmt->close();

                } else {
                    $message = "File Upload Failed!";
                }

            } else {
                $message = "Only PDF files are allowed!";
            }

        } else {
            $message = "File must be smaller than 2 MB!";
        }

    } else {
        $message = "Please select a PDF file!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Homework Upload</title>
</head>
<body>

<h1>Oakwood Boarding Institute</h1>
<h2>Teacher Homework Upload</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST" enctype="multipart/form-data">

    <label>Homework Title:</label><br>
    <input type="text" name="title" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea>
    <br><br>

    <label>Select Homework PDF:</label><br>
    <input type="file" name="homework_file"
           accept=".pdf,application/pdf" required>
    <br><br>

    <button type="submit">Upload Homework</button>

</form>

</body>
</html>