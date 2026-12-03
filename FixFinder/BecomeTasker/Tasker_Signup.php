<?php
// Database configuration
include('../DB_Connection/db.php'); // Ensure this path is correct and the file exists

// Create the `taskers` table if it does not exist
$tableSql = "CREATE TABLE IF NOT EXISTS taskers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    area VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password
    $area = $conn->real_escape_string($_POST['area']);
    $category = $conn->real_escape_string($_POST['category']);

    // Insert data into the table
    $sql = "INSERT INTO taskers (name, email, password, area, category) 
            VALUES ('$name', '$email', '$password', '$area', '$category')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../Login/login.php"); // Redirect to login page
        exit();
    } else {
        echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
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
    <title>Tasker</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   
</head>

<body>
    <div class="outer-container">
        <div class="container">
            <div class="image-section">
                <img src="../images/Tasker_img.png" alt="Tasker performing tasks">
            </div>
            <div class="form-section">
                <h1>Earn money your way</h1>
                <p>See how much you can make tasking on TaskRabbit</p>
                <form action="" method="post">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>

                    <label for="area">Select your area</label>
                    <select id="area" name="area">
                        <option value="Islamabad">Islamabad</option>
                    </select>

                    <label for="category">Choose a Category</label>
                    <select id="category" name="category">
                        <option value="help-moving">Help Moving</option>
                        <option value="Painting">Painting</option>
                        <option value="Cleaning">Cleaning</option>
                        <option value="Mounting">Mounting TV</option>
                        <option value="Electrician">Electrician</option>
                        <option value="Plumber">Plumbing</option>
                        <option value="Gardener">Gardening</option>
                        <option value="Car_Washing">Car Washing</option>
                        <option value="Furniture_Assembly">Furniture Assembly</option>
                    </select>

                    <p><strong>PKR 1200</strong> per Day</p>
                    <button type="submit">Get started</button>
                    <p>Already have an account? <a href="../Login/Login.php">Sign in</a></p>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
