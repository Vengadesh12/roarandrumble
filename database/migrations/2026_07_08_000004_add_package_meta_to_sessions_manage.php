<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sessions_manage')) {
            Schema::table('sessions_manage', function (Blueprint $table) {
                if (! Schema::hasColumn('sessions_manage', 'package_name')) {
                    $table->string('package_name')->nullable()->after('package_id');
                }

                if (! Schema::hasColumn('sessions_manage', 'package_price')) {
                    $table->decimal('package_price', 12, 2)->default(0)->after('package_name');
                }

                if (! Schema::hasColumn('sessions_manage', 'package_name_above_2')) {
                    $table->string('package_name_above_2')->nullable()->after('package_price');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_price_above_2')) {
                    $table->decimal('package_price_above_2', 12, 2)->default(0)->after('package_name_above_2');
                }

                if (! Schema::hasColumn('sessions_manage', 'package_name_below_2')) {
                    $table->string('package_name_below_2')->nullable()->after('package_price_above_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_price_below_2')) {
                    $table->decimal('package_price_below_2', 12, 2)->default(0)->after('package_name_below_2');
                }

                if (! Schema::hasColumn('sessions_manage', 'package_name_adult')) {
                    $table->string('package_name_adult')->nullable()->after('package_price_below_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_price_adult')) {
                    $table->decimal('package_price_adult', 12, 2)->default(0)->after('package_name_adult');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sessions_manage')) {
            Schema::table('sessions_manage', function (Blueprint $table) {
                foreach ([
                    'package_price_adult','package_name_adult',
                    'package_price_below_2','package_name_below_2',
                    'package_price_above_2','package_name_above_2',
                    'package_price','package_name'
                ] as $col) {
                    if (Schema::hasColumn('sessions_manage', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
