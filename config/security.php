<?php

return [
    'force_https' => (bool) env('APP_FORCE_HTTPS', false),
    'hsts_enabled' => (bool) env('SECURITY_HSTS_ENABLED', false),
    'hsts_max_age' => (int) env('SECURITY_HSTS_MAX_AGE', 31536000),
    'trusted_proxies' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('TRUSTED_PROXIES', '')),
    ))),
];
