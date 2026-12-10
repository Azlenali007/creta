<?php
return [
    'csrf_token_name' => 'csrf_token',
    'password_min_length' => 6,
    'max_login_attempts' => 5,
    'lockout_time' => 900, // 15 minutes
    'session_secure' => false, // Set to true in production with HTTPS
    'session_http_only' => true,
];
