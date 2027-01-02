<?php
include "connection.php";

// Only handle data sent by the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

// Check the input on the server too
if ($name === "" || $message === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || mb_strlen($name) > 30 || mb_strlen($email) > 50) {
    echo "Please fill in all fields correctly. <a href='contact.html'>Go back</a>";
    exit;
}

try {
    mysqli_select_db($connection, "Website_db");

    // The ? marks keep user text separate from the SQL command
    $stmt = mysqli_prepare($connection, "INSERT INTO Message(name, email, message) VALUES(?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

    if (mysqli_stmt_execute($stmt)) {
        echo "Message sent successfully! <a href='contact.html'>Go back</a>";
    } else {
        echo "Sorry, your message could not be sent. <a href='contact.html'>Go back</a>";
    }
} catch (mysqli_sql_exception $e) {
    echo "Database error. Did you run db_table.php first? <a href='contact.html'>Go back</a>";
}
?>
