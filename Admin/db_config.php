<?php


$host = "localhost"; // Database host
$user = "root"; // Database username
$pass = ""; // Database password (leave empty if no password)
$dbname = "clothies_rental"; // Database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
