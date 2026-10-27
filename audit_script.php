<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleDetail;
use App\Services\BusinessDecisionEngine;
use Carbon\Carbon;

$sales = DB::table('sales')->get();
$stats = [
    'total_sales' => $sales->count(),
    'by_status' => $sales->groupBy('payment_status')->map->count(),
    'min_date' => $sales->min('sale_date'),
    'max_date' => $sales->max('sale_date'),
    'products_count' => DB::table('products')->count(),
    'customers_count' => DB::table('customers')->count(),
    'details_count' => DB::table('sale_details')->count()
];

echo json_encode(['db_stats' => $stats], JSON_PRETTY_PRINT);
echo "\n==== ENGINE OUTPUT ====\n";

$engine = app(BusinessDecisionEngine::class);
$endDate = Carbon::now();
$startDate = Carbon::today()->subDays(29);
$findings = $engine->evaluate($startDate, $endDate, '30 Hari Terakhir');

$findingList = [];
foreach ($findings as $f) {
    $findingList[] = [
        'id' => $f->id,
        'title' => $f->title,
        'actual_value' => $f->actual_value,
        'reason' => $f->reason,
        'priority' => $f->priority,
    ];
}

echo json_encode($findingList, JSON_PRETTY_PRINT);
