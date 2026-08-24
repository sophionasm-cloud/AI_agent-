<?php

require_once __DIR__ . '/gemini.php';
require_once __DIR__ . '/memory.php';
require_once __DIR__ . '/tool_registry.php';
require_once __DIR__ . '/tools/save_note.php';
require_once __DIR__ . '/tools/get_notes.php';

function run_tool(
    string $name,
    array $args,
    string $sessionId
): string {

    return match ($name) {
        'save_note' => save_note_tool($args, $sessionId),

        'get_notes' => get_notes_tool($sessionId),

        default => json_encode([
            'success' => false,
            'message' => 'Unknown tool'
        ])
    };
}

function run_agent(
    string $message,
    string $sessionId
): string {

    $memories = get_memories($sessionId);

    $history = [];

    foreach ($memories as $memory) {

        if (
            $memory['role'] !== 'user' &&
            $memory['role'] !== 'model'
        ) {
            continue;
        }

        $history[] = [
            'role' => $memory['role'],
            'parts' => [
                [
                    'text' => $memory['content']
                ]
            ]
        ];
    }

    $history[] = [
        'role' => 'user',
        'parts' => [
            [
                'text' => $message
            ]
        ]
    ];

    $tools = tool_definitions();

    $maxSteps = 5;

    for ($step = 0; $step < $maxSteps; $step++) {

        $response = gemini_request(
            $history,
            $tools
        );

        $parsed = parse_gemini_response($response);

        if ($parsed['type'] === 'text') {

            $text = $parsed['text'];

            save_memory(
                $sessionId,
                'model',
                $text
            );

            return $text;
        }

        if ($parsed['type'] === 'function_call') {

            $toolName = $parsed['name'];
            $toolArgs = $parsed['args'];

            $result = run_tool(
                $toolName,
                $toolArgs,
                $sessionId
            );

            $functionCallPart = [
                'functionCall' => [
                    'name' => $toolName,
                    'args' => (object) $toolArgs
                ]
            ];

            if (!empty($parsed['thoughtSignature'])) {
                $functionCallPart['thoughtSignature'] =
                    $parsed['thoughtSignature'];
            }

            $history[] = [
                'role' => 'model',
                'parts' => [
                    $functionCallPart
                ]
            ];

            $history[] = [
                'role' => 'user',
                'parts' => [
                    [
                        'functionResponse' => [
                            'name' => $toolName,
                            'response' => [
                                'content' => $result
                            ]
                        ]
                    ]
                ]
            ];

            continue;
        }
    }

    return 'I could not complete the task within the allowed number of steps.';
}