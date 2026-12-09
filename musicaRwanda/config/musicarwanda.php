<?php

return [
    // Single toggle for swappable demo data.
    // When true, UI may use bundled demo data / seeded demo records.
    // When false, UI points media_api_base to the Express+Mongoose backend.
    'demo_mode' => filter_var(env('MUSICARWANDA_DEMO_MODE', true), FILTER_VALIDATE_BOOL),

    // Laravel remains source of truth for users/artists.
    'artist_api_base' => env('MUSICARWANDA_ARTIST_API_BASE', '/api'),

    // Express + Mongoose "YouTube" backend for media/uploads/likes/comments/playlists.
    'youtube_backend_url' => rtrim(
        env('YOUTUBE_BACKEND_URL', env('MUSICARWANDA_MEDIA_API_BASE', 'http://localhost:8012')),
        '/'
    ),

    // When enabled, hit GET {youtube_backend_url}/api/v1/health and use the
    // reported server.url (host/port discovery) if present.
    'youtube_backend_discovery' => filter_var(
        env('YOUTUBE_BACKEND_DISCOVERY', true),
        FILTER_VALIDATE_BOOL
    ),

    // Shared HMAC secret matching the Express ACCESS_TOKEN_SECRET. When set,
    // Laravel can mint short-lived JWTs for proxied authenticated calls.
    'youtube_backend_jwt_secret' => env('YOUTUBE_BACKEND_JWT_SECRET', env('ACCESS_TOKEN_SECRET')),

    // HTTP timeout (seconds) for backend calls / health checks.
    'youtube_backend_timeout' => (int) env('YOUTUBE_BACKEND_TIMEOUT', 4),

    // Base path for the Express v1 API (discovered URL + this suffix).
    'media_api_base' => env('MUSICARWANDA_MEDIA_API_BASE', 'http://127.0.0.1:8012/api/v1'),

    'owner' => [
        'name' => 'Yves Niyonshuti',
        'city' => 'Kigali',
        'country' => 'Rwanda',
    ],
];
