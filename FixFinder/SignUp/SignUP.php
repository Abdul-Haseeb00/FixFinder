<?php


include('../DB_Connection/db.php');


$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    email VARCHAR(255) NOT NULL UNIQUE, 
    password VARCHAR(255) NOT NULL, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === FALSE) {
    die("Error creating table: " . $conn->error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    // Validate passwords match
    if ($password !== $confirm_password) {
        echo "Passwords do not match!";
        exit;
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and bind
    $sql = "INSERT INTO users (email, password) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("ss", $email, $hashed_password);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Sign-up successful!";
        header("Location: ../Login/Login.php"); // Redirect to the login page
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - FixFinder</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="form-container">
            <h2>Sign Up</h2>
            <p>Let's start your wonderful journey with FixFinder</p>
            <form id="signup-form" action="" method="post">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                <span class="feedback" id="email-feedback"></span>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <span class="feedback" id="password-feedback"></span>

                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
                <span class="feedback" id="confirm-password-feedback"></span>

                <div class="terms">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">By signing up, you accept our <a href="#">Terms & Condition</a> and <a href="#">Privacy Policy</a></label>
                </div>

                <button type="submit">Sign Up</button>
            </form>
            <p class="login-link">Already have an account? <a href="../Login/Login.php">Log in</a></p>
        </div>
        <div class="image-container">
            <img src="../images/Login_Page.jpg" alt="Person with headphones">
        </div>
    </div>

    <script src="SignUP.js"></script>
</body>

</html>
