<?php

namespace App\Http\Controllers;

use App\DTOs\AiRecommendation;
use App\Services\AiRecommendationService;
use App\Services\BusinessContextService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AiRecommendationController extends Controller
{
    protected BusinessContextService $contextService;

    protected AiRecommendationService $aiService;

    public function __construct(
        BusinessContextService $contextService,
        AiRecommendationService $aiService
    ) {
        $this->contextService = $contextService;
        $this->aiService = $aiService;
    }

    /**
     * Display the AI recommendations page with business context summary.
     */
    public function index(Request $request)
    {
        $period = $request->input('period', '30_days');
        [$startDate, $endDate, $periodLabel] = $this->resolveDateRange($period);

        // Build factual business context from current database records
        $context = $this->contextService->buildContext($startDate, $endDate, $periodLabel);

        // Check if recommendations for this period exist in user session
        $sessionKey = 'taktik_ai_recommendations_'.$period;
        $savedData = session()->get($sessionKey);

        $recommendationData = null;
        if (! empty($savedData) && is_array($savedData)) {
            $recObjects = [];
            foreach (($savedData['recommendations'] ?? []) as $rec) {
                $recObjects[] = new AiRecommendation($rec);
            }

            $recommendationData = [
                'summary' => $savedData['summary'] ?? '',
                'data_limitations' => $savedData['data_limitations'] ?? [],
                'recommendations' => $recObjects,
                'generated_at' => $savedData['generated_at'] ?? '',
                'provider' => $savedData['provider'] ?? '',
                'model' => $savedData['model'] ?? '',
            ];
        }

        $isConfigured = $this->aiService->isConfigured();
        $provider = strtoupper($this->aiService->getProvider());
        $model = $this->aiService->getModel();

        return view('pages.recommendations.index', compact(
            'period',
            'periodLabel',
            'context',
            'recommendationData',
            'isConfigured',
            'provider',
            'model'
        ));
    }

    /**
     * Trigger AI recommendation generation via backend API call.
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'period' => 'required|string|in:today,7_days,30_days,this_month,last_month',
        ]);

        $period = $validated['period'];
        [$startDate, $endDate, $periodLabel] = $this->resolveDateRange($period);

        // 1. Gather validated factual data
        $context = $this->contextService->buildContext($startDate, $endDate, $periodLabel);

        // 2. Call AI service through backend
        $result = $this->aiService->generateRecommendations($context);

        if ($result['status'] === 'success') {
            $sessionKey = 'taktik_ai_recommendations_'.$period;
            session()->put($sessionKey, [
                'summary' => $result['data']['summary'],
                'data_limitations' => $result['data']['data_limitations'],
                'recommendations' => array_map(fn ($r) => $r->toArray(), $result['data']['recommendations']),
                'generated_at' => $result['data']['generated_at'],
                'provider' => $result['data']['provider'],
                'model' => $result['data']['model'],
            ]);

            return redirect()->route('recommendations.index', ['period' => $period])
                ->with('ai_success', 'Rekomendasi strategi AI berhasil disusun berdasarkan data aktual.');
        }

        if ($result['status'] === 'not_configured') {
            return redirect()->route('recommendations.index', ['period' => $period])
                ->with('ai_warning', $result['message']);
        }

        return redirect()->route('recommendations.index', ['period' => $period])
            ->with('ai_error', $result['message']);
    }

    /**
     * Clear stored recommendation cache for the selected period.
     */
    public function reset(Request $request)
    {
        $period = $request->input('period', '30_days');
        session()->forget('taktik_ai_recommendations_'.$period);

        return redirect()->route('recommendations.index', ['period' => $period])
            ->with('ai_info', 'Riwayat analisis rekomendasi untuk periode ini telah direset.');
    }

    /**
     * Helper to resolve period string to date boundaries.
     */
    protected function resolveDateRange(string $period): array
    {
        $endDate = Carbon::now();
        $startDate = Carbon::now();

        switch ($period) {
            case 'today':
                $startDate = Carbon::today();
                $periodLabel = 'Hari Ini';
                break;
            case '7_days':
                $startDate = Carbon::today()->subDays(6);
                $periodLabel = '7 Hari Terakhir';
                break;
            case '30_days':
                $startDate = Carbon::today()->subDays(29);
                $periodLabel = '30 Hari Terakhir';
                break;
            case 'this_month':
                $startDate = Carbon::today()->startOfMonth();
                $periodLabel = 'Bulan Ini';
                break;
            case 'last_month':
                $startDate = Carbon::today()->subMonth()->startOfMonth();
                $endDate = Carbon::today()->subMonth()->endOfMonth();
                $periodLabel = 'Bulan Sebelumnya';
                break;
            default:
                $startDate = Carbon::today()->subDays(29);
                $periodLabel = '30 Hari Terakhir';
        }

        return [$startDate, $endDate, $periodLabel];
    }
}
