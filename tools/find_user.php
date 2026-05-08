<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$id = DB::table('users')->where('id', 41)->first();
$byEmail = DB::table('users')->where('email', '201107350')->first();
$byName = DB::table('users')->where('name', 'Jinpa Zangmo')->first();

echo "by id:\n".json_encode($id, JSON_PRETTY_PRINT)."\n\nby email:\n".json_encode($byEmail, JSON_PRETTY_PRINT)."\n\nby name:\n".json_encode($byName, JSON_PRETTY_PRINT)."\n";
