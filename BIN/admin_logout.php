<?php
// admin_logout.php
session_start();
session_unset(); // Clear all session variables
session_destroy(); // Destroy the session

// Redirect to admin_login.php after logout
header('Location: admin_login.php');
exit();
?>
