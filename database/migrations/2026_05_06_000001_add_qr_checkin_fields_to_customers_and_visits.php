<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('customers') && ! Schema::hasColumn('customers', 'qr_token')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('qr_token', 64)->nullable()->unique()->after('age');
            });
        }

        if (Schema::hasTable('visits') && ! Schema::hasColumn('visits', 'checked_out_at')) {
            Schema::table('visits', function (Blueprint $table) {
                $table->timestamp('checked_out_at')->nullable()->after('visited_at');
            });

            DB::table('visits')
                ->whereNull('checked_out_at')
                ->update(['checked_out_at' => DB::raw('visited_at')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('visits') && Schema::hasColumn('visits', 'checked_out_at')) {
            Schema::table('visits', function (Blueprint $table) {
                $table->dropColumn('checked_out_at');
            });
        }

        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'qr_token')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropUnique(['qr_token']);
                $table->dropColumn('qr_token');
            });
        }
    }
};
