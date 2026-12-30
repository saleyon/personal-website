<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

$remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocalRequest = in_array($remoteAddress, ['127.0.0.1', '::1'], true);
if (!$isLocalRequest) {
    $expectedUser = getenv('MESSAGES_USER') ?: '';
    $expectedPassword = getenv('MESSAGES_PASSWORD') ?: '';
    $providedUser = $_SERVER['PHP_AUTH_USER'] ?? '';
    $providedPassword = $_SERVER['PHP_AUTH_PW'] ?? '';
    if ($expectedUser === '' || $expectedPassword === '') {
        http_response_code(403);
        echo json_encode(['error' => 'Message viewing is limited to the local server.']);
        exit;
    }
    if (!hash_equals($expectedUser, $providedUser) || !hash_equals($expectedPassword, $providedPassword)) {
        http_response_code(401);
        header('WWW-Authenticate: Basic realm="Website messages", charset="UTF-8"');
        echo json_encode(['error' => 'Authentication required.']);
        exit;
    }
}

try {
    require __DIR__ . '/database.php';
    $result = $conn->query('SELECT name, email, message, submitted_at FROM contact_messages ORDER BY submitted_at DESC, id DESC');
    $messages = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
    $conn->close();
    echo json_encode(['messages' => $messages], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $error) {
    error_log('Message list database error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Messages could not be read from the database.']);
}