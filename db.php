<?php
// Database configuration
$servername = "localhost"; // Typically 'localhost' for local development
$username = "root"; // Your database username
$password = ""; // Your database password (leave empty if no password)
$dbname = "user_registration"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); // Display error if connection fails
}

// Optional: Set character set to UTF-8 for proper encoding of characters
$conn->set_charset("utf8");

// Connection successful
// You can now use $conn in your other PHP scripts
?>
