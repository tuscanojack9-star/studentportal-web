<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['student'])) {
    header("Location: login.php");
    exit();
}

$student = $_SESSION['student'];
$student_id = $student['student_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard {
            width: 600px;
            margin: 60px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 8px;
        }

        .dashboard h1 {
            margin-bottom: 10px;
        }

        .info p {
            margin: 5px 0;
        }

        .actions a {
            display: inline-block;
            margin: 10px 5px 20px 0;
            padding: 8px 14px;
            background: #2c7be5;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .actions a.logout {
            background: #dc3545;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background: #f4f6f8;
        }
    </style>
</head>

<body>

<div class="dashboard">

    <h1>Welcome, <?php echo htmlspecialchars($student['fullname']); ?></h1>

    <div class="info">
        <p><strong>Student ID:</strong> <?php echo $student['student_id']; ?></p>
        <p><strong>Email:</strong> <?php echo $student['email']; ?></p>
        <p><strong>Course:</strong> <?php echo $student['course']; ?></p>
    </div>

    <div class="actions">
        <a href="upload.php">Upload Assignment</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <h2>Your Uploaded Files</h2>

    <table>
        <tr>
            <th>File Name</th>
            <th>Date Uploaded</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query(
            "SELECT * FROM uploads 
             WHERE student_id='$student_id' 
             ORDER BY uploaded_at DESC"
        );

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['filename']) . "</td>
                        <td>" . $row['uploaded_at'] . "</td>
                        <td>
                            <a href='" . $row['filepath'] . "' target='_blank'>
                                View / Download
                            </a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr>
                    <td colspan='3'>No files uploaded yet.</td>
                  </tr>";
        }
        ?>

    </table>

</div>

</body>
</html>

