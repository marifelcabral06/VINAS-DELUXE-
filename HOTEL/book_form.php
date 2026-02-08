<?php
session_start(); // Start the session

// Database connection
$mysqli = new mysqli('localhost', 'root', '', 'hotel');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $checkIn = $_POST['checkIn'] ?? '';
    $checkOut = $_POST['checkOut'] ?? '';
    $age = $_POST['age'];
    $paymentMethod = $_POST['paymentMethod'];

    // Handle file upload (proof of payment)
    $uploadFile = null;
    if (isset($_FILES['proofOfPayment']) && $_FILES['proofOfPayment']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $uploadFile = $uploadDir . basename($_FILES['proofOfPayment']['name']);
        move_uploaded_file($_FILES['proofOfPayment']['tmp_name'], $uploadFile);
    }

    // Insert booking only if proof of payment and dates are valid
    if ($uploadFile !== null && !empty($checkIn) && !empty($checkOut)) {
        $stmt = $mysqli->prepare("INSERT INTO bookings (full_name, email, proof_of_payment, check_in, check_out, age, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $fullName, $email, $uploadFile, $checkIn, $checkOut, $age, $paymentMethod);

        if ($stmt->execute()) {
            $_SESSION['booking_success'] = true; // Set session variable for success message
        }

        $stmt->close();
    }
}

$mysqli->close();

// Redirect back to rooms.php
header("Location: rooms.php");
exit;
?>
