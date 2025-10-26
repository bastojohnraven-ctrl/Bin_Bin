<?php
session_start();
require_once 'db_connect.php';

// Check if $conn is set and valid (assuming db_connect.php sets $conn for MySQLi)
if (!isset($conn) || !$conn) {
    die("Database connection failed. Please check db_connect.php.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usernameOrEmail === '' || $password === '') {
        $_SESSION['login_error'] = 'Please fill in all fields.';
        header('Location: login.php');
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php'); // ✅ SUCCESS → go to dashboard
        exit();
    } else {
        $_SESSION['login_error'] = 'Invalid username/email or password.';
        header('Location: login.php'); // ✅ FAIL → back to login
        exit();
    }
    $stmt->close();
} else {
    header('Location: login.php'); // ✅ direct URL access
    exit();
}
?>