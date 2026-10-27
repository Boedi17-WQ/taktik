<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Business Decision Engine Configuration
    |--------------------------------------------------------------------------
    |
    | Thresholds and rules for the deterministic business decision engine.
    |
    */

    'decisions' => [
        // Produk
        'min_stock_threshold' => 10,             // Stok di bawah atau sama dengan nilai ini dianggap berisiko
        'sales_decline_threshold' => 20,         // Persentase penurunan untuk trigger Rule C (%)
        'slow_moving_days' => 30,                // Tidak terjual selama N hari dianggap lambat (Rule E)
        'min_activity_for_decline' => 5,         // Minimum unit terjual di periode sebelumnya untuk mengukur decline yang valid

        // Pelanggan
        'idle_customer_days' => 30,              // Berapa hari tanpa transaksi dianggap idle (Rule F)
        'repeat_buyer_min_tx' => 3,              // Minimum transaksi untuk dianggap pelanggan berulang (Rule G)
        'high_value_customer_top_n' => 10,       // Top N pelanggan (dalam persen atau rank absolut, misal top 10 absolut) untuk Rule H
    ],

    /*
    |--------------------------------------------------------------------------
    | AI Recommendation Engine Configuration (Phase 8)
    |--------------------------------------------------------------------------
    |
    | Configuration for backend LLM integration (Gemini, OpenAI, etc.).
    | API calls are strictly handled from Laravel backend via Laravel HTTP Client.
    |
    */
    'ai' => [
        'provider' => env('TAKTIK_AI_PROVIDER', 'gemini'), // 'gemini' or 'openai'
        'api_key' => env('TAKTIK_AI_API_KEY', env('GEMINI_API_KEY', env('OPENAI_API_KEY', ''))),
        'model' => env('TAKTIK_AI_MODEL', env('GEMINI_MODEL', 'gemini-2.5-flash')),
        'timeout' => (int) env('TAKTIK_AI_TIMEOUT', 45),
        'verify_ssl' => (bool) env('AI_VERIFY_SSL', env('APP_ENV') === 'production'),
        'temperature' => (float) env('TAKTIK_AI_TEMPERATURE', 0.2),
        'gemini_base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        'openai_base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
    ],
];
