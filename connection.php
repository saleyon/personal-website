<?php
$host="localhost";
$username="root";
$password="";
$connection=mysqli_connect($host, $username, $password);

// for Amharic text
mysqli_set_charset($connection, "utf8mb4");
// if($connection)
// {
// 	echo"Connected successfully.<br>";
// }
// else
// {
// 	echo "Error in connection".mysqli_error($connection);
// }
?>