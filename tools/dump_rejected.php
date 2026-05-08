<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$rows = DB::table('leave_application')
    ->whereRaw("LOWER(COALESCE(HoD_status, '')) = 'rejected'")
    ->whereNotNull('HoD_reason')
    ->orderByDesc('HoD_action_at')
    ->limit(20)
    ->get();

echo json_encode($rows, JSON_PRETTY_PRINT);
