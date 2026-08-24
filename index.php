<?php

require_once __DIR__ . '/agent.php';

header('Content-Type: application/json');

$input = json_decode(
    file_get_contents('php://input'),
    true
);

if (!is_array($input)) {
    http_response_code(400);

    echo json_encode([
        'error' => 'Invalid JSON body'
    ]);

    exit;
}

$message = trim($input['message'] ?? '');
$sessionId = trim($input['session_id'] ?? '');

if ($message === '' || $sessionId === '') {
    http_response_code(400);

    echo json_encode([
        'error' => 'message and session_id are required'
    ]);

    exit;
}

try {

    $reply = run_agent(
        $message,
        $sessionId
    );

    echo json_encode([
        'reply' => $reply,
        'session_id' => $sessionId
    ]);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        'error' => $e->getMessage()
    ]);
}