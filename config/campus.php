<?php

return [

    'school_name' => env('SCHOOL_NAME', 'Your School Name'),

    'auth_mode' => env('AUTH_MODE', 'admin_managed'),

    'allowed_email_domains' => array_values(array_filter(array_map(
        'trim',
        explode(',', strtolower((string) env('ALLOWED_EMAIL_DOMAINS', '')))
    ))),

    'password_min_length' => (int) env('PASSWORD_MIN_LENGTH', 8),

];

