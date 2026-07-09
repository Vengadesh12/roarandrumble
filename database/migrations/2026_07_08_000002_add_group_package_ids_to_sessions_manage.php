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
        if (Schema::hasTable('sessions_manage')) {
            Schema::table('sessions_manage', function (Blueprint $table) {
                if (! Schema::hasColumn('sessions_manage', 'package_id_above_2')) {
                    $table->unsignedBigInteger('package_id_above_2')->nullable()->after('package_id');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_id_below_2')) {
                    $table->unsignedBigInteger('package_id_below_2')->nullable()->after('package_id_above_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_id_adult')) {
                    $table->unsignedBigInteger('package_id_adult')->nullable()->after('package_id_below_2');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('sessions_manage')) {
            Schema::table('sessions_manage', function (Blueprint $table) {
                if (Schema::hasColumn('sessions_manage', 'package_id_adult')) {
                    $table->dropColumn('package_id_adult');
                }
                if (Schema::hasColumn('sessions_manage', 'package_id_below_2')) {
                    $table->dropColumn('package_id_below_2');
                }
                if (Schema::hasColumn('sessions_manage', 'package_id_above_2')) {
                    $table->dropColumn('package_id_above_2');
                }
            });
        }
    }
};
