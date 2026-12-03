<?php
// Database configuration
include('../DB_Connection/db.php'); // Ensure this path is correct and the file exists

// Create the `TaskList` table if it does not exist
$tableSql = "CREATE TABLE IF NOT EXISTS TaskList (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city VARCHAR(255) NOT NULL,
    address VARCHAR(255) NOT NULL,
    task_detail TEXT NOT NULL,
    task_type VARCHAR(50) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($tableSql) === FALSE) {
    die("Error creating table: " . $conn->error);
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $city = $conn->real_escape_string($_POST['city']);
    $address = $conn->real_escape_string($_POST['address']);
    $task_detail = $conn->real_escape_string($_POST['task-detail']);
    $task_type = $conn->real_escape_string($_POST['task-type']);
    $duration = $conn->real_escape_string($_POST['duration']);

    // Insert data into the table
    $sql = "INSERT INTO TaskList (city, address, task_detail, task_type, duration) 
            VALUES ('$city', '$address', '$task_detail', '$task_type', '$duration')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>New record created successfully</p>";
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasker Form</title>
    <link rel="stylesheet" href="style.css">
   
    </style>
</head>
<body>
    <div class="outer-container">
        <div class="container">
            <div class="image-section">
                <img src="../images/Tasker_img.png" alt="Tasker performing tasks">
            </div>
            <div class="text-section">
                <h1>Find a Tasker</h1>
                <p>Fill in the details to find a tasker for your needs</p>
                <form action="" method="post">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" required>
                    
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" required>

                    <label for="task-detail">Task Detail</label>
                    <textarea id="task-detail" name="task-detail" rows="3" required></textarea>

                    <label for="task-type">Task Type</label>
                    <select id="task-type" name="task-type" required>
                        <option value="plumbing">Plumbing</option>
                        <option value="electrical">Electrical</option>
                        <option value="cleaning">Cleaning</option>
                        <option value="moving">Moving</option>
                    </select>

                    <label for="duration">Duration of Service</label>
                    <select id="duration" name="duration" required>
                        <option value="1-hour">1 Hour</option>
                        <option value="2-hours">2 Hours</option>
                        <option value="half-day">Half Day</option>
                        <option value="full-day">Full Day</option>
                    </select>

                    <button type="submit">Find</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
