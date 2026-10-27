<?php

namespace App\Http\Controllers;

use App\Services\BusinessDecisionEngine;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DecisionEngineController extends Controller
{
    protected $decisionEngine;

    public function __construct(BusinessDecisionEngine $decisionEngine)
    {
        $this->decisionEngine = $decisionEngine;
    }

    public function index(Request $request)
    {
        $period = $request->get('period', '30_days');
        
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

        $findings = $this->decisionEngine->evaluate($startDate, $endDate, $periodLabel);

        // Summaries
        $totalFindings = count($findings);
        $highPriority = count(array_filter($findings, fn($f) => $f->priority === 'High'));
        $mediumPriority = count(array_filter($findings, fn($f) => $f->priority === 'Medium'));
        $lowPriority = count(array_filter($findings, fn($f) => $f->priority === 'Low'));

        return view('pages.decisions.index', compact(
            'period', 'periodLabel', 'findings', 'totalFindings', 'highPriority', 'mediumPriority', 'lowPriority'
        ));
    }
}
