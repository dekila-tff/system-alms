<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('leave_application')) {
            Schema::table('leave_application', function (Blueprint $table) {
                if (! Schema::hasColumn('leave_application', 'HoD_reason')) {
                    $table->text('HoD_reason')->nullable()->after('HoD_action_at');
                }
                if (! Schema::hasColumn('leave_application', 'medical_superintendent_reason')) {
                    $table->text('medical_superintendent_reason')->nullable()->after('medical_superintendent_action_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('leave_application')) {
            Schema::table('leave_application', function (Blueprint $table) {
                if (Schema::hasColumn('leave_application', 'HoD_reason')) {
                    $table->dropColumn('HoD_reason');
                }
                if (Schema::hasColumn('leave_application', 'medical_superintendent_reason')) {
                    $table->dropColumn('medical_superintendent_reason');
                }
            });
        }
    }
};
