<?php

namespace App\Console\Commands;

use App\Services\AiRecommendationService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class CheckAiStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'taktik:check-ai';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Periksa status koneksi, validitas kunci API, dan limit kuota model AI (Gemini / OpenAI)';

    /**
     * Execute the console command.
     */
    public function handle(AiRecommendationService $aiService): int
    {
        $this->info('====================================================');
        $this->info('    TAKTIK AI — Pengecekan Status & Limit Kuota API ');
        $this->info('====================================================');

        $provider = strtoupper($aiService->getProvider());
        $model = $aiService->getModel();
        $this->line("Provider Aktif : <comment>{$provider}</comment>");
        $this->line("Model Default  : <comment>{$model}</comment>");
        $this->line('Menghubungi endpoint resmi...');

        $status = $aiService->checkApiStatus();

        $this->newLine();
        $this->table(
            ['Parameter', 'Hasil Pengecekan'],
            [
                ['Status API Key', $status['is_configured'] ? 'Terkonfigurasi' : 'Belum Dikonfigurasi'],
                ['Validitas API Key', $status['is_valid'] === true ? 'VALID' : ($status['is_valid'] === false ? 'TIDAK VALID' : 'N/A')],
                ['Terkena Limit / Kuota Habis', $status['is_rate_limited'] ? 'YA (LIMIT / 429)' : 'TIDAK (AMAN)'],
                ['Kode Status HTTP', $status['http_code'] ?? 'N/A'],
                ['Kecepatan Respons (Latency)', $status['latency_ms'] ? "{$status['latency_ms']} ms" : 'N/A'],
                ['Status Kesimpulan', $status['status']],
            ]
        );

        $this->newLine();
        if ($status['status'] === 'OK') {
            $this->info('✓ '.$status['message']);
            if (! empty($status['available_models'])) {
                $this->line('Model yang dapat digunakan: '.implode(', ', $status['available_models']));
            }

            return SymfonyCommand::SUCCESS;
        }

        if ($status['status'] === 'RATE_LIMITED') {
            $this->error('✗ '.$status['message']);
            $this->warn('Saran: Tunggu beberapa menit untuk reset rate-limit per menit, atau buat API Key baru di Google AI Studio.');

            return SymfonyCommand::FAILURE;
        }

        $this->error('✗ '.$status['message']);

        return SymfonyCommand::FAILURE;
    }
}
