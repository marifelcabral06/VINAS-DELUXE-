<?php
session_start();
session_unset(); // Unset all session variables
session_destroy(); // Destroy session data

// Redirect to the homepage (index.php)
header("Location: index.php");
exit;
?>
