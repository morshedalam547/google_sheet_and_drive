<?php

return [
    'spreadsheet_id' => env('GOOGLE_SHEET_ID'),
    'sheet'          => env('GOOGLE_SHEETS_SHEET'),

    'service' => [
        'file' => storage_path('app/google/credentials.json'),
    ],

    // 🔹 Google Drive Folder ID (যেখানে ফাইল আপলোড হবে)
    'drive' => [
        'folder_id' => env('GOOGLE_DRIVE_FOLDER_ID'),
    ],
];