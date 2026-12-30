<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = 'website_db';

$conn = new mysqli($host, $user, $password);
$conn->set_charset('utf8mb4');
$conn->query("CREATE DATABASE IF NOT EXISTS `website_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($database);
?>