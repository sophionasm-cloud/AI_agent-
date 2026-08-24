<?php

require_once __DIR__ . '/../config.php';

function get_notes_tool(string $sessionId): string
{
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT id, note, created_at
         FROM agent_notes
         WHERE session_id = :session_id
         ORDER BY created_at DESC"
    );

    $stmt->execute([
        ':session_id' => $sessionId
    ]);

    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return json_encode([
        'success' => true,
        'notes' => $notes
    ]);
}