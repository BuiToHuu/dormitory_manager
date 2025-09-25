<?php

return [
    'secret' => env('JWT_SECRET'),
    'algorithm' => env('JWT_ALGORITHM', 'HS256'),
    'ttl' => env('JWT_TTL', 60), // in minutes
    'refresh_ttl' => env('JWT_REFRESH_TTL', 20160), // in minutes (default: 2 weeks)
    'auth_header' => env('JWT_AUTH_HEADER', 'Authorization'),
    'auth_header_prefix' => env('JWT_AUTH_HEADER_PREFIX', 'Bearer'),
];
