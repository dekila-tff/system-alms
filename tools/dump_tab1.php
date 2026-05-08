<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$row = DB::table('tab1')->where('employee_id', 41)->first();
echo json_encode($row, JSON_PRETTY_PRINT);
