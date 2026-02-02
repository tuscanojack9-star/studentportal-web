<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student'])) {
    header("Location: login.php");
}

if (isset($_POST['upload'])) {
    $student_id = $_SESSION['student']['student_id'];
    $file = $_FILES['file'];

    $allowed = ['pdf', 'docx', 'jpg', 'png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo "File type not allowed!";
        exit;
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        echo "File too large (Max: 5MB)";
        exit;
    }

    $newName = time() . "_" . $file['name'];
    $path = "uploads/" . $newName;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        $sql = "INSERT INTO uploads (student_id, filename, filepath)
                VALUES ('$student_id', '{$file['name']}', '$path')";
        $conn->query($sql);
        echo "File uploaded successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Upload Assignment</title>
</head>
<body>
<form method="post" enctype="multipart/form-data">
    <h2>Upload Assignment</h2>
    <input type="file" name="file" required>
    <button name="upload">Upload</button>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</form>
</body>
</html>
