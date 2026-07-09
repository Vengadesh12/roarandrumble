<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
        if (Schema::hasTable('play_bills')) {
            Schema::table('play_bills', function (Blueprint $table) {
                foreach (['adults_total','below2_total','above2_total','adults_count','below2_count','above2_count'] as $col) {
                    if (Schema::hasColumn('play_bills', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
