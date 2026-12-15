<?php

return [
    // Railway's edge is the only permitted ingress for the production service.
    'proxies' => env('RAILWAY_ENVIRONMENT_ID') ? 'REMOTE_ADDR' : null,
];
