<?php
include "connection.php";

// "IF NOT EXISTS" lets you run this page more than once
$database = "CREATE DATABASE IF NOT EXISTS Website_db CHARACTER SET utf8mb4";
if (mysqli_query($connection, $database)) {
    echo "Database ready.<br>";
} else {
    die("Error creating database: " . mysqli_error($connection));
}

mysqli_select_db($connection, "Website_db");

$table = "CREATE TABLE IF NOT EXISTS Message(
    Num int AUTO_INCREMENT PRIMARY KEY,
    name varchar(30),
    email varchar(50),
    message text,
    submitted_at timestamp default current_timestamp
)";
if (mysqli_query($connection, $table)) {
    echo "Table ready.<br>";
} else {
    echo "Error creating table: " . mysqli_error($connection);
}
?>
