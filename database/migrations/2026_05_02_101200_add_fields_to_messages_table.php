<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('messages')) {
            return;
        }

        Schema::table('messages', function (Blueprint $table) {
            if (! Schema::hasColumn('messages', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }
            if (! Schema::hasColumn('messages', 'recipient_id')) {
                $table->unsignedBigInteger('recipient_id')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('messages', 'content')) {
                $table->text('content')->nullable()->after('recipient_id');
            }
            if (! Schema::hasColumn('messages', 'is_read')) {
                $table->boolean('is_read')->default(false)->after('content');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('messages')) {
            return;
        }

        Schema::table('messages', function (Blueprint $table) {
            if (Schema::hasColumn('messages', 'is_read')) {
                $table->dropColumn('is_read');
            }
            if (Schema::hasColumn('messages', 'content')) {
                $table->dropColumn('content');
            }
            if (Schema::hasColumn('messages', 'recipient_id')) {
                $table->dropColumn('recipient_id');
            }
            if (Schema::hasColumn('messages', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
};
