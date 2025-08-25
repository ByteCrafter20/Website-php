<?php
// Database settings
$host = "localhost";   
$user = "root";        
$pass = "";            
$dbname = "mywebsite"; 

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Admin credentials (simple version — later you can use hashed passwords in DB)
$admin_username = "admin";
$admin_password = "password123";
?>