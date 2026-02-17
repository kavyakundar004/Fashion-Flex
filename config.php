<?php
// config.php - Database configuration
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'clothies_rental');
define('DB_USER', 'root'); // Replace with your DB username
define('DB_PASS', '');     // Replace with your DB password

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>