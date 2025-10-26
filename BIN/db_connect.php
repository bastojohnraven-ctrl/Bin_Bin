<?php
// Database connection (adjust credentials as needed)
$servername = "sql207.infinityfree.com";
$username = "if0_40257155"; // Change to your DB username
$password = "ciHNyk0m8q"; // Change to your DB password
$dbname = "if0_40257155_db_bin"; // Change to your DB name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>