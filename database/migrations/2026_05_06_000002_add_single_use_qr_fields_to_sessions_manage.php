<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sessions_manage')) {
            return;
        }

        Schema::table('sessions_manage', function (Blueprint $table) {
            if (! Schema::hasColumn('sessions_manage', 'qr_token')) {
                $table->string('qr_token', 64)->nullable()->unique()->after('is_active');
            }

            if (! Schema::hasColumn('sessions_manage', 'qr_checked_in_at')) {
                $table->timestamp('qr_checked_in_at')->nullable()->after('qr_token');
            }

            if (! Schema::hasColumn('sessions_manage', 'qr_checked_out_at')) {
                $table->timestamp('qr_checked_out_at')->nullable()->after('qr_checked_in_at');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('sessions_manage')) {
            return;
        }

        Schema::table('sessions_manage', function (Blueprint $table) {
            if (Schema::hasColumn('sessions_manage', 'qr_checked_out_at')) {
                $table->dropColumn('qr_checked_out_at');
            }

            if (Schema::hasColumn('sessions_manage', 'qr_checked_in_at')) {
                $table->dropColumn('qr_checked_in_at');
            }

            if (Schema::hasColumn('sessions_manage', 'qr_token')) {
                $table->dropUnique(['qr_token']);
                $table->dropColumn('qr_token');
            }
        });
    }
};
