<?php
$servername = "localhost";
$username = "root"; // Default XAMPP MySQL user
$password = ""; // No password for XAMPP MySQL by default
$database = "hotel"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
