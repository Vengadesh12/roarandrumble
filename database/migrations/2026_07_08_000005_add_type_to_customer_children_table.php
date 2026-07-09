<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('customer_children')) {
            Schema::table('customer_children', function (Blueprint $table) {
                if (! Schema::hasColumn('customer_children', 'type')) {
                    $table->string('type')->nullable()->after('age');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('customer_children') && Schema::hasColumn('customer_children', 'type')) {
            Schema::table('customer_children', function (Blueprint $table) {
                $table->dropColumn('type');
            });
        }
    }
};