<?php
// 1. Database credentials (Default XAMPP settings)
$host = "localhost";
$username = "root";
$password = ""; 
$dbname = "website_db";

// 2. Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}