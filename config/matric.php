<?php

return [
    'uploads_path' => public_path('uploads'),

    'legacy_uploads_path' => env(
        'LEGACY_UPLOADS_PATH',
        'C:/laragon/www/FYP PROJECT/uploads',
    ),
    'programmes' => [
        'MS39' => 'Diploma Computer Science - MS39',
        'MS36' => 'Diploma Multimedia - MS36',
        'BT02' => 'Bachelor of Information Technology (Networking) - BT02',
        'BT05' => 'Bachelor of Information Technology (Information System) - BT05',
    ],

    'diploma_codes' => ['MS39', 'MS36'],

    'bachelor_codes' => ['BT02', 'BT05'],

    'faculties' => [
        'Faculty Multimedia Creative and Computing - FMKK',
        'Faculty Syariah undang Undang - FSU',
        'Faculty Pengajian Peradaban Islam - FPPI',
    ],

    'sessions' => [
        '2025/2026 - I',
        '2025/2026 - II',
    ],
];
