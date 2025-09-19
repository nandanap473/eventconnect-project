<?php
$host = 'localhost';
$dbName = 'eventconnect';
$username = 'root';
$password = '';

// Create connection
$conn = new mysqli($host, $username, $password, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
