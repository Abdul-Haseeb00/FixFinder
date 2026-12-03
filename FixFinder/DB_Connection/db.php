<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fixfinder";


$conn = new mysqli($servername, $username, $password,$dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$dbname = "fixfinder";
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
?>
