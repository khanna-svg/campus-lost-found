<?php

return [

    'url' => rtrim((string) env('SUPABASE_URL', ''), '/'),

    'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY'),

    'buckets' => [

        'photos' => env('SUPABASE_PHOTOS_BUCKET', 'item-photos'),

        'evidence' => env('SUPABASE_EVIDENCE_BUCKET', 'claim-evidence'),
    ],

    'max_upload_kb' => 5120,

];

