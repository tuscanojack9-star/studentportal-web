<?php
include 'db.php';

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (student_id, fullname, email, course, password)
            VALUES ('$student_id', '$fullname', '$email', '$course', '$password')";

    if ($conn->query($sql)) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Register</title>
</head>
<body>
<form method="post">
    <h2>Student Registration</h2>
    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="course" placeholder="Course" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Register</button>
    <p><a href="login.php">Already have an account?</a></p>
</form>
</body>
</html>
