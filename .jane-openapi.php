<?php

return [
    'openapi-file' => __DIR__ . '/openapi.yaml',
    'namespace' => 'ShipStream\Ups\Api',
    'directory' => __DIR__ . '/src/Api',
    'throw-unexpected-status-code' => true,
    // Lazy proxies would defer the request, and its exceptions, to the first property read.
    'default-fetch-mode' => 'eager',
];
