<?php

function gemini_request(
    array $contents,
    array $tools = []
): array
{
    $apiKey = getenv('GEMINI_API_KEY');

    if (!$apiKey) {
        throw new Exception('GEMINI_API_KEY is not configured.');
    }

    $url =
        'https://generativelanguage.googleapis.com/v1beta/models/' .
        'gemini-3.6-flash:generateContent?key=' .
        urlencode($apiKey);

    $payload = [
        'contents' => $contents
    ];

    if (!empty($tools)) {
        $payload['tools'] = [
            [
                'functionDeclarations' => $tools
            ]
        ];
    }

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'
        ],
        CURLOPT_POSTFIELDS => json_encode($payload)
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        throw new Exception(
            'cURL error: ' . curl_error($ch)
        );
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    $data = json_decode($response, true);

    if ($httpCode >= 400) {
        throw new Exception(
            'Gemini API error: ' . $response
        );
    }

    return $data;
}

function gemini_text(array $contents): string
{
    $response = gemini_request($contents);

    return $response['candidates'][0]['content']['parts'][0]['text']
        ?? '';
}

function parse_gemini_response(array $response): array
{
    $part = $response['candidates'][0]['content']['parts'][0] ?? [];

    if (isset($part['functionCall'])) {
        return [
            'type' => 'function_call',
            'name' => $part['functionCall']['name'],
            'args' => $part['functionCall']['args'] ?? [],
            'thoughtSignature' => $part['thoughtSignature'] ?? null
        ];
    }

    return [
        'type' => 'text',
        'text' => $part['text'] ?? ''
    ];
}