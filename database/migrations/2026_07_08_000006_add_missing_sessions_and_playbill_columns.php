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
                if (! Schema::hasColumn('sessions_manage', 'package_id_above_2')) {
                    $table->unsignedBigInteger('package_id_above_2')->nullable()->after('package_price');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_name_above_2')) {
                    $table->string('package_name_above_2')->nullable()->after('package_id_above_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_price_above_2')) {
                    $table->decimal('package_price_above_2', 12, 2)->default(0)->after('package_name_above_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_id_below_2')) {
                    $table->unsignedBigInteger('package_id_below_2')->nullable()->after('package_price_above_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_name_below_2')) {
                    $table->string('package_name_below_2')->nullable()->after('package_id_below_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_price_below_2')) {
                    $table->decimal('package_price_below_2', 12, 2)->default(0)->after('package_name_below_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_id_adult')) {
                    $table->unsignedBigInteger('package_id_adult')->nullable()->after('package_price_below_2');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_name_adult')) {
                    $table->string('package_name_adult')->nullable()->after('package_id_adult');
                }
                if (! Schema::hasColumn('sessions_manage', 'package_price_adult')) {
                    $table->decimal('package_price_adult', 12, 2)->default(0)->after('package_name_adult');
                }
            });
        }

        if (Schema::hasTable('play_bills')) {
            Schema::table('play_bills', function (Blueprint $table) {
                if (! Schema::hasColumn('play_bills', 'above2_count')) {
                    $table->unsignedInteger('above2_count')->default(0)->after('extra_amount');
                }
                if (! Schema::hasColumn('play_bills', 'below2_count')) {
                    $table->unsignedInteger('below2_count')->default(0)->after('above2_count');
                }
                if (! Schema::hasColumn('play_bills', 'adults_count')) {
                    $table->unsignedInteger('adults_count')->default(0)->after('below2_count');
                }
                if (! Schema::hasColumn('play_bills', 'above2_total')) {
                    $table->decimal('above2_total', 12, 2)->default(0)->after('adults_count');
                }
                if (! Schema::hasColumn('play_bills', 'below2_total')) {
                    $table->decimal('below2_total', 12, 2)->default(0)->after('above2_total');
                }
                if (! Schema::hasColumn('play_bills', 'adults_total')) {
                    $table->decimal('adults_total', 12, 2)->default(0)->after('below2_total');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sessions_manage')) {
            Schema::table('sessions_manage', function (Blueprint $table) {
                foreach ([
                    'package_price_adult',
                    'package_name_adult',
                    'package_id_adult',
                    'package_price_below_2',
                    'package_name_below_2',
                    'package_id_below_2',
                    'package_price_above_2',
                    'package_name_above_2',
                    'package_id_above_2',
                    'package_price',
                    'package_name',
                ] as $column) {
                    if (Schema::hasColumn('sessions_manage', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('play_bills')) {
            Schema::table('play_bills', function (Blueprint $table) {
                foreach ([
                    'adults_total',
                    'below2_total',
                    'above2_total',
                    'adults_count',
                    'below2_count',
                    'above2_count',
                ] as $column) {
                    if (Schema::hasColumn('play_bills', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};