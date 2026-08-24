<?php

function tool_definitions(): array
{
    return [
        [
            'name' => 'save_note',
            'description' => 'Save an important note for the user.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'note' => [
                        'type' => 'string',
                        'description' => 'The note that should be saved.'
                    ]
                ],
                'required' => ['note']
            ]
        ],
       [
    'name' => 'get_notes',
    'description' => 'Retrieve the notes saved for the current user session.',
    'parameters' => [
        'type' => 'object'
    ]
]
    ];
}