<?php

//for contact/message

$host = "localhost";  // Keep as "localhost" for XAMPP
$user = "root";       // Default username for local MySQL
$pass = "";           // Leave blank if no password
$dbname = "Hotel";    // Your database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>



