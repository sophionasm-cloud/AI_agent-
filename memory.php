<?php

require_once 'config.php';

function save_memory(
    string $sessionId,
    string $role,
    string $content
): void {
    global $pdo;

    $stmt = $pdo->prepare(
        "INSERT INTO agent_memory (session_id, role, content)
         VALUES (:session_id, :role, :content)"
    );

    $stmt->execute([
        ':session_id' => $sessionId,
        ':role' => $role,
        ':content' => $content
    ]);
}

function get_memories(string $sessionId): array
{
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT role, content
         FROM agent_memory
         WHERE session_id = :session_id
         ORDER BY id ASC"
    );

    $stmt->execute([
        ':session_id' => $sessionId
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}