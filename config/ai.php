<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Service URL
    |--------------------------------------------------------------------------
    | The base URL of the Python FastAPI AI service.
    | This service handles K-Means clustering and customer segmentation.
    */
    'service_url' => env('AI_SERVICE_URL', 'http://127.0.0.1:8001'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    | Maximum seconds to wait for a response from the AI service.
    */
    'timeout' => (int) env('AI_SERVICE_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Authentication Token
    |--------------------------------------------------------------------------
    | Optional bearer token for AI service authentication.
    | Leave empty if the service does not require authentication.
    */
    'token' => env('AI_SERVICE_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Default K value for K-Means clustering
    |--------------------------------------------------------------------------
    */
    'default_k' => 3,

    /*
    |--------------------------------------------------------------------------
    | Minimum customers required before segmentation can be triggered
    |--------------------------------------------------------------------------
    */
    'min_customers_for_segmentation' => 10,

];
