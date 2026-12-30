<?php
declare(strict_types=1);

function showResult(int $status, string $heading, string $message): void
{
    http_response_code($status);
    $safeHeading = htmlspecialchars($heading, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . $safeHeading . ' | Desalew Gashaye</title><link rel="stylesheet" href="style.css"></head><body><main class="section"><div class="container"><div class="heading"><h1>' . $safeHeading . '</h1><p>' . $safeMessage . '</p><p><a class="button primary" href="contact.html">Back to contact</a></p></div></div></main></body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    showResult(405, 'Method not allowed', 'Submit the contact form to send a message.');
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
    showResult(422, 'Missing information', 'Please enter your name, email address, and message.');
}
if (strlen($name) > 100 || strlen($email) > 150 || strlen($message) > 10000) {
    showResult(422, 'Message too long', 'Please shorten your name, email address, or message and try again.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showResult(422, 'Invalid email address', 'Please enter a valid email address and try again.');
}

try {
    require __DIR__ . '/database.php';
    $statement = $conn->prepare('INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)');
    $statement->bind_param('sss', $name, $email, $message);
    $statement->execute();
    $statement->close();
    $conn->close();
} catch (Throwable $error) {
    error_log('Contact form database error: ' . $error->getMessage());
    showResult(500, 'Message not saved', 'The database could not save your message. Please try again later.');
}

showResult(200, 'Message saved', 'Thank you. Your message was saved to the website database.');
?>