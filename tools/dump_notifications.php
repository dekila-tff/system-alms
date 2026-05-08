<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$rows = DB::table('notifications')
    ->whereRaw("JSON_EXTRACT(data, '$.application_id') = ?", [31])
    ->orderByDesc('created_at')
    ->get();

echo json_encode($rows, JSON_PRETTY_PRINT);
