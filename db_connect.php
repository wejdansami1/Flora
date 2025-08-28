<?php
// Database connection parameters
$servername = "localhost";
$username = "root";      // Change to your MySQL username
$password = "";          // Change to your MySQL password
$dbname = "flora_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to ensure proper handling of special characters
$conn->set_charset("utf8mb4");