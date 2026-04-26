<?php

return [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Library Catalog',
    'smsPilot' => [
        'apiKey' => getenv('SMSPILOT_API_KEY') ?: 'эмулятор',
        'sender' => 'INFORM',
    ],
    'reportCacheTtl' => 600,
    'coverUploadDir' => '@webroot/uploads/covers',
    'coverUploadUrl' => '@web/uploads/covers',
];
