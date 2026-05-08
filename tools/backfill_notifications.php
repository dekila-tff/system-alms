<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Notifications\LeaveStatusChanged;
use Illuminate\Support\Facades\Log;

$rows = DB::table('leave_application')
    ->whereRaw("LOWER(COALESCE(HoD_status, '')) = 'rejected'")
    ->orWhereRaw("LOWER(COALESCE(medical_superintendent_status, '')) = 'rejected'")
    ->orderByDesc('HoD_action_at')
    ->limit(200)
    ->get();

foreach ($rows as $row) {
    $appId = $row->application_id;
    $existing = DB::table('notifications')->whereRaw("JSON_EXTRACT(data, '$.application_id') = ?", [$appId])->first();
    if ($existing) continue;

    // resolve user
    $tab = DB::table('tab1')->where('employee_id', $row->employee_id)->select('employee_id','eid','employee_name')->first();
    $userModel = null;
    if ($tab && isset($tab->eid) && str_contains((string)$tab->eid, '@')) {
        $userModel = User::where('email', $tab->eid)->first();
    }
    if (!$userModel) {
        // try by users.employee_id
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'employee_id')) {
            $u = DB::table('users')->where('employee_id', $row->employee_id)->first();
            if ($u) $userModel = User::find($u->id);
        }
    }
    if (!$userModel && $tab && isset($tab->eid)) {
        $userModel = User::where('email', $tab->eid)->first();
    }
    if (!$userModel) {
        $userModel = User::where('id', $row->employee_id)->first();
    }
    if (!$userModel && $tab && isset($tab->employee_name)) {
        $userModel = User::where('name', $tab->employee_name)->first();
    }

    if (!$userModel) {
        Log::warning('Backfill: no user for leave', ['application_id'=>$appId,'employee_id'=>$row->employee_id,'tab_eid'=>$tab->eid ?? null]);
        continue;
    }

    $status = strtolower(trim($row->HoD_status ?? $row->medical_superintendent_status ?? '')) ?: 'rejected';
    $reason = $status === 'rejected' ? ($row->HoD_reason ?? $row->medical_superintendent_reason ?? null) : null;
    $payload = ['application_id'=>$appId,'status'=>$status,'acted_by'=>($row->HoD_status === 'rejected' ? 'HoD' : 'MS'),'acted_by_id'=>$row->HoD_action_by ?? $row->medical_superintendent_action_by ?? null,'reason'=>$reason,'created_at'=>now()->toDateTimeString()];

    try {
        $userModel->notify(new LeaveStatusChanged($payload));
        Log::info('Backfill: notified user', ['user_id'=>$userModel->id,'application_id'=>$appId]);
    } catch (\Throwable $e) {
        Log::error('Backfill: failed to notify', ['error'=>$e->getMessage(),'application_id'=>$appId]);
    }
}

echo "Backfill complete\n";
