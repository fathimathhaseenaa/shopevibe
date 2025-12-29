<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');  // your MySQL username
define('DB_PASS', '');      // your MySQL password
define('DB_NAME', 'shopvibe_db');

// Create database connection
function getDatabaseConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");
    return $conn;
}
?>
