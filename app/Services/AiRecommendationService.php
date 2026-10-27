<?php

namespace App\Services;

use App\DTOs\AiRecommendation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;
use Throwable;

class AiRecommendationService
{
    /**
     * Check if AI provider configuration is present.
     */
    public function isConfigured(): bool
    {
        $apiKey = $this->getApiKey();
        return !empty($apiKey);
    }

    /**
     * Get active API Key from configuration.
     */
    public function getApiKey(): string
    {
        return trim((string) config('taktik.ai.api_key', ''));
    }

    /**
     * Determine active AI provider ('gemini' or 'openai').
     */
    public function getProvider(): string
    {
        $explicit = config('taktik.ai.provider');
        if (!empty($explicit)) {
            return strtolower($explicit);
        }

        $key = $this->getApiKey();
        if (str_starts_with($key, 'AIza')) {
            return 'gemini';
        }
        if (str_starts_with($key, 'sk-')) {
            return 'openai';
        }

        return 'gemini';
    }

    /**
     * Get configured AI model name.
     */
    public function getModel(): string
    {
        $provider = $this->getProvider();
        $configured = config('taktik.ai.model');

        if (!empty($configured)) {
            return $configured;
        }

        return $provider === 'openai' ? 'gpt-4o-mini' : 'gemini-2.5-flash';
    }

    /**
     * Check if the configured Gemini (or AI) API is valid, active, and whether it has hit rate/quota limits.
     *
     * @return array [is_configured => bool, is_valid => bool, is_rate_limited => bool, status => string, message => string, http_code => int|null, latency_ms => float|null, available_models => array]
     */
    public function checkApiStatus(): array
    {
        if (!$this->isConfigured()) {
            return [
                'is_configured' => false,
                'is_valid' => false,
                'is_rate_limited' => false,
                'status' => 'NOT_CONFIGURED',
                'message' => 'API Key belum dikonfigurasi di file .env (GEMINI_API_KEY / TAKTIK_AI_API_KEY).',
                'http_code' => null,
                'latency_ms' => null,
                'available_models' => [],
            ];
        }

        $apiKey = $this->getApiKey();
        $provider = $this->getProvider();
        $timeout = (int) config('taktik.ai.timeout', 20);
        $verifySsl = (bool) config('taktik.ai.verify_ssl', false);

        $client = Http::timeout($timeout);
        if (!$verifySsl) {
            $client = $client->withoutVerifying();
        }

        $startTime = microtime(true);

        try {
            if ($provider === 'openai') {
                $baseUrl = rtrim(config('taktik.ai.openai_base_url', 'https://api.openai.com/v1'), '/');
                $response = $client->withToken($apiKey)->get("{$baseUrl}/models");
            } else {
                $baseUrl = rtrim(config('taktik.ai.gemini_base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
                $response = $client->get("{$baseUrl}/models?key={$apiKey}");
            }

            $latencyMs = round((microtime(true) - $startTime) * 1000, 1);
            $statusCode = $response->status();
            $body = $response->json();

            // Status 200: API Key valid dan Kuota Tersedia (TIDAK LIMIT)
            if ($response->successful()) {
                $models = [];
                if ($provider === 'openai') {
                    $models = array_column($body['data'] ?? [], 'id');
                } else {
                    foreach ($body['models'] ?? [] as $m) {
                        if (in_array('generateContent', $m['supportedGenerationMethods'] ?? [])) {
                            $models[] = str_replace('models/', '', $m['name']);
                        }
                    }
                }

                return [
                    'is_configured' => true,
                    'is_valid' => true,
                    'is_rate_limited' => false,
                    'status' => 'OK',
                    'message' => "API Gemini AKTIF & TIDAK LIMIT! Koneksi berhasil dalam {$latencyMs}ms. Ditemukan " . count($models) . " model aktif.",
                    'http_code' => 200,
                    'latency_ms' => $latencyMs,
                    'available_models' => array_slice($models, 0, 10),
                ];
            }

            // Status 429: Rate Limit / Quota Exceeded (LIMIT)
            if ($statusCode === 429) {
                return [
                    'is_configured' => true,
                    'is_valid' => true,
                    'is_rate_limited' => true,
                    'status' => 'RATE_LIMITED',
                    'message' => 'API TERKENA LIMIT (Quota/Rate Limit Exceeded - 429). Kuota permintaan gratis atau harian telah habis.',
                    'http_code' => 429,
                    'latency_ms' => $latencyMs,
                    'available_models' => [],
                ];
            }

            // Status 400 / 403: API Key Invalid / Unauthorized
            if ($statusCode === 400 || $statusCode === 401 || $statusCode === 403) {
                $errDetail = $body['error']['message'] ?? 'API Key tidak valid atau otorisasi ditolak.';
                return [
                    'is_configured' => true,
                    'is_valid' => false,
                    'is_rate_limited' => false,
                    'status' => 'INVALID_KEY',
                    'message' => "API Key tidak valid atau tidak memiliki izin akses (HTTP {$statusCode}): {$errDetail}",
                    'http_code' => $statusCode,
                    'latency_ms' => $latencyMs,
                    'available_models' => [],
                ];
            }

            return [
                'is_configured' => true,
                'is_valid' => false,
                'is_rate_limited' => false,
                'status' => 'ERROR',
                'message' => "Penyedia AI merespons dengan status {$statusCode}: " . ($body['error']['message'] ?? 'Terjadi kesalahan.'),
                'http_code' => $statusCode,
                'latency_ms' => $latencyMs,
                'available_models' => [],
            ];

        } catch (ConnectionException $e) {
            $msg = $e->getMessage();
            if (str_contains($msg, 'cURL error 60')) {
                return [
                    'is_configured' => true,
                    'is_valid' => null,
                    'is_rate_limited' => false,
                    'status' => 'SSL_ERROR',
                    'message' => 'Sertifikat SSL lokal Windows gagal diverifikasi (cURL error 60). Atur AI_VERIFY_SSL=false di file .env.',
                    'http_code' => null,
                    'latency_ms' => null,
                    'available_models' => [],
                ];
            }

            return [
                'is_configured' => true,
                'is_valid' => null,
                'is_rate_limited' => false,
                'status' => 'CONNECTION_ERROR',
                'message' => 'Koneksi ke server Google AI melebihi batas waktu (timeout) atau terblokir jaringan: ' . $msg,
                'http_code' => null,
                'latency_ms' => null,
                'available_models' => [],
            ];
        } catch (Throwable $e) {
            return [
                'is_configured' => true,
                'is_valid' => null,
                'is_rate_limited' => false,
                'status' => 'EXCEPTION',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
                'http_code' => null,
                'latency_ms' => null,
                'available_models' => [],
            ];
        }
    }

    /**
     * Generate business recommendations from validated context using AI API.
     *
     * @param array $context Structured business metrics and Phase 7 findings
     * @return array [status => 'success'|'error'|'not_configured', 'message' => ..., 'data' => ...]
     */
    public function generateRecommendations(array $context): array
    {
        if (!$this->isConfigured()) {
            return [
                'status' => 'not_configured',
                'message' => 'API Key model AI belum dikonfigurasi. Tambahkan GEMINI_API_KEY atau TAKTIK_AI_API_KEY pada file .env untuk mengaktifkan rekomendasi cerdas.',
                'data' => null,
            ];
        }

        $provider = $this->getProvider();
        $model = $this->getModel();
        $timeout = (int) config('taktik.ai.timeout', 30);

        $systemPrompt = $this->buildSystemPrompt();
        $userPrompt = $this->buildUserPrompt($context);

        try {
            if ($provider === 'openai') {
                $response = $this->callOpenAi($systemPrompt, $userPrompt, $model, $timeout);
            } else {
                $response = $this->callGemini($systemPrompt, $userPrompt, $model, $timeout);
            }

            if (!$response->successful()) {
                $statusCode = $response->status();
                $errorBody = $response->json();
                $errorMessage = $this->mapHttpErrorMessage($statusCode, $errorBody);

                Log::warning('AI Recommendation API error', [
                    'provider' => $provider,
                    'status' => $statusCode,
                    'error' => $errorMessage,
                ]);

                return [
                    'status' => 'error',
                    'message' => $errorMessage,
                    'data' => null,
                ];
            }

            $rawText = $this->extractResponseText($provider, $response->json());
            $parsed = $this->parseAndValidateJson($rawText);

            if ($parsed === null) {
                return [
                    'status' => 'error',
                    'message' => 'Respons dari model AI tidak sesuai dengan format JSON yang diharapkan.',
                    'data' => null,
                ];
            }

            // Convert recommendations to DTOs
            $recommendationObjects = [];
            foreach (($parsed['recommendations'] ?? []) as $rec) {
                $recommendationObjects[] = new AiRecommendation($rec);
            }

            return [
                'status' => 'success',
                'message' => 'Rekomendasi berhasil dibuat oleh model AI.',
                'data' => [
                    'summary' => $parsed['summary'] ?? '',
                    'data_limitations' => $parsed['data_limitations'] ?? ($context['data_limitations'] ?? []),
                    'recommendations' => $recommendationObjects,
                    'generated_at' => now()->translatedFormat('d F Y H:i:s'),
                    'provider' => strtoupper($provider),
                    'model' => $model,
                ],
            ];

        } catch (ConnectionException $e) {
            $msg = $e->getMessage();
            Log::error('AI Recommendation connection error: ' . $msg);

            if (str_contains($msg, 'cURL error 60')) {
                return [
                    'status' => 'error',
                    'message' => 'Sertifikat SSL lokal Windows gagal diverifikasi (cURL error 60). Pastikan AI_VERIFY_SSL=false diatur pada file .env.',
                    'data' => null,
                ];
            }

            return [
                'status' => 'error',
                'message' => 'Koneksi ke penyedia AI melebihi batas waktu (timeout). Periksa jaringan internet atau coba beberapa saat lagi.',
                'data' => null,
            ];
        } catch (Throwable $e) {
            Log::error('AI Recommendation unexpected error: ' . $e->getMessage());
            return [
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem saat menghubungi penyedia AI: ' . $e->getMessage(),
                'data' => null,
            ];
        }
    }

    /**
     * Call Google Gemini REST API.
     */
    protected function callGemini(string $systemPrompt, string $userPrompt, string $model, int $timeout)
    {
        $apiKey = $this->getApiKey();
        $baseUrl = rtrim(config('taktik.ai.gemini_base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $url = "{$baseUrl}/models/{$model}:generateContent?key={$apiKey}";
        $verifySsl = (bool) config('taktik.ai.verify_ssl', false);

        $client = Http::timeout($timeout);
        if (!$verifySsl) {
            $client = $client->withoutVerifying();
        }

        return $client->post($url, [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $systemPrompt . "\n\n" . $userPrompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => (float) config('taktik.ai.temperature', 0.2),
                'responseMimeType' => 'application/json',
            ],
        ]);
    }

    /**
     * Call OpenAI REST API.
     */
    protected function callOpenAi(string $systemPrompt, string $userPrompt, string $model, int $timeout)
    {
        $apiKey = $this->getApiKey();
        $baseUrl = rtrim(config('taktik.ai.openai_base_url', 'https://api.openai.com/v1'), '/');
        $url = "{$baseUrl}/chat/completions";
        $verifySsl = (bool) config('taktik.ai.verify_ssl', false);

        $client = Http::timeout($timeout)->withToken($apiKey);
        if (!$verifySsl) {
            $client = $client->withoutVerifying();
        }

        return $client->post($url, [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
            'temperature' => (float) config('taktik.ai.temperature', 0.2),
            'response_format' => ['type' => 'json_object'],
        ]);
    }

    /**
     * Extract raw text from provider JSON response.
     */
    protected function extractResponseText(string $provider, ?array $body): string
    {
        if (empty($body)) {
            return '';
        }

        if ($provider === 'openai') {
            return $body['choices'][0]['message']['content'] ?? '';
        }

        // Gemini format
        return $body['candidates'][0]['content']['parts'][0]['text'] ?? '';
    }

    /**
     * Parse raw string into valid JSON array and clean markdown backticks if present.
     */
    protected function parseAndValidateJson(string $text): ?array
    {
        $text = trim($text);
        
        // Strip markdown ```json ... ``` wrapper if model generated it
        if (str_starts_with($text, '```json')) {
            $text = substr($text, 7);
        } elseif (str_starts_with($text, '```')) {
            $text = substr($text, 3);
        }

        if (str_ends_with($text, '```')) {
            $text = substr($text, 0, -3);
        }

        $text = trim($text);

        $decoded = json_decode($text, true);
        if (!is_array($decoded) || !isset($decoded['recommendations'])) {
            return null;
        }

        return $decoded;
    }

    /**
     * Map HTTP error codes to clear, professional user-facing messages.
     */
    protected function mapHttpErrorMessage(int $statusCode, ?array $errorBody): string
    {
        if ($statusCode === 401 || $statusCode === 403) {
            return 'Otorisasi API gagal (401/403). Kunci API (API Key) tidak valid atau tidak memiliki izin akses ke model tersebut.';
        }

        if ($statusCode === 429) {
            return 'Batas kuota permintaan API (Rate Limit / Quota Exceeded) telah tercapai. Harap tunggu beberapa saat atau periksa kuota akun AI Anda.';
        }

        if ($statusCode >= 500) {
            return 'Server penyedia layanan AI sedang mengalami kendala internal (500). Silakan coba lagi beberapa saat.';
        }

        $rawMessage = $errorBody['error']['message'] ?? ($errorBody['message'] ?? 'Kode status ' . $statusCode);
        return 'Panggilan API AI gagal: ' . $rawMessage;
    }

    /**
     * System prompt establishing role, domain context, and strict factual compliance.
     */
    protected function buildSystemPrompt(): string
    {
        return <<<PROMPT
Anda adalah "TAKTIK AI" — Asisten Konsultan Strategi Bisnis Khusus Toko Kelontong, Toko Sembako, dan Ritel UMKM Indonesia.
Tugas Anda adalah membaca data aktual ringkasan penjualan, inventaris stok, perilaku transaksi, dan temuan awal dari Phase 7 (Business Decision Engine), kemudian menyusun rekomendasi bisnis yang konkret, berdasar data, dan relevan.

ATURAN KETAT INTEGRITAS DATA (WAJIB DIPATUHI):
1. DILARANG KERAS mengarang (hallucination) angka transaksi, omzet, persentase penurunan/kenaikan, atau riwayat pelanggan yang TIDAK tertera pada data input.
2. DILARANG membuat asumsi penyebab penurunan penjualan di luar bukti data yang diberikan.
3. DILARANG memproyeksikan laba atau perkiraan keuntungan fiktif yang tidak dapat diukur.
4. JIKA data terbatas (misalnya hanya ada 1-2 transaksi, atau tidak ada data pembanding), nyatakan keterbatasan tersebut secara eksplisit dalam bagian data_limitations dan catatan risiko.
5. Rekomendasi harus realistis untuk toko sembako: fokus pada perputaran stok barang cepat rusak/kebutuhan pokok, restock barang menipis, promosi bundling sembako wajar, dan kebersihan pencatatan.
6. Rekomendasi TIDAK BOLEH mengubah data otomatis; ini adalah saran analitis untuk pemilik toko.

FORMAT OUTPUT (HARUS STRICT JSON TANPA TEKS LAIN):
{
  "summary": "Ringkasan eksekutif kondisi bisnis toko sembako dalam 2-3 kalimat lugas.",
  "data_limitations": [
    "Poin keterbatasan data aktual yang harus disadari pemilik toko..."
  ],
  "recommendations": [
    {
      "title": "Judul rekomendasi singkat, padat, dan jelas",
      "category": "Kategori rekomendasi (pilih salah satu: Stok & Pengadaan, Promosi & Penjualan, Operasional Toko, Retensi Pelanggan)",
      "priority": "Tinggi / Sedang / Rendah",
      "problem_or_opportunity": "Uraian masalah atau peluang bisnis yang teridentifikasi secara objektif",
      "data_evidence": "Bukti data spesifik yang mendukung rekomendasi ini (sebutkan nama produk, angka stok aktual, omzet, atau temuan Phase 7 yang relevan)",
      "suggested_action": "Tindakan praktis dan terukur yang dapat dilakukan pemilik toko",
      "risk_or_limitation_note": "Hal yang harus diverifikasi pemilik toko sebelum mengambil tindakan, atau potensi risiko operasional"
    }
  ]
}
PROMPT;
    }

    /**
     * User prompt providing structured business context.
     */
    protected function buildUserPrompt(array $context): string
    {
        $contextJson = json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
Berikut adalah data bisnis aktual toko sembako untuk periode: {$context['period_label']} ({$context['start_date']} s/d {$context['end_date']}).

DATA AKTUAL:
{$contextJson}

INSTRUKSI:
1. Evaluasi ringkasan penjualan, kondisi stok (habis vs menipis), produk berkinerja tinggi vs lambat, serta temuan Phase 7.
2. Susun 3 hingga 5 rekomendasi bisnis terbaik berdasarkan prioritas urgensi dan kekuatan bukti data.
3. Cantumkan bukti data aktual pada kolom "data_evidence" untuk setiap rekomendasi.
4. Hasilkan respons dalam format STRICT JSON sesuai skema yang telah ditentukan.
PROMPT;
    }
}
