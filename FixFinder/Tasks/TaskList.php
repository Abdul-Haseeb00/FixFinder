<?php

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Include database connection
include('../DB_Connection/db.php');

// Fetch data from tasklist table
$sql = "SELECT city, task_type, address, duration FROM tasklist";
$result = $conn->query($sql);

// Check for query errors
if ($result === false) {
    die("Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FixFinder</title>
    <style>
        :root {
            --primary-color: #260363;
            }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            border-bottom: 1px solid #ccc;
            color: var(--primary-color);
        }
        .header .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }
        .header .user {
            display: flex;
            align-items: center;
        }
        .header .user span {
            margin-left: 10px;
        }
        .header .user img {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            color: f5f5f5;
        }
        .tasks {
            padding: 20px;
        }
        .tasks h2 {
            color: #3b007f;
        }
        .tasks table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: white;
        }
        .tasks th, .tasks td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .tasks th {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">FixFinder</div>
        <div class="user">
            <img src="../images/profile.png" alt="User Icon">
            <span><?php echo htmlspecialchars($_SESSION["email"]); ?></span>
        </div>
    </div>
    <div class="tasks">
        <h2>Tasks</h2>
        <table>
            <thead>
                <tr>
                    <th>City</th>
                    <th>Task Type</th>
                    <th>Address</th>
                    <th>Duration</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row["city"]) . "</td>
                                <td>" . htmlspecialchars($row["task_type"]) . "</td>
                                <td>" . htmlspecialchars($row["address"]) . "</td>
                                <td>" . htmlspecialchars($row["duration"]) . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No tasks found</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
