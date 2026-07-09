<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('customers')) {
            Schema::table('customers', function (Blueprint $table) {
                if (! Schema::hasColumn('customers', 'email')) {
                    $table->string('email')->nullable()->after('contact');
                }

                if (! Schema::hasColumn('customers', 'address')) {
                    $table->text('address')->nullable()->after('email');
                }

                if (! Schema::hasColumn('customers', 'children_count')) {
                    $table->unsignedInteger('children_count')->default(0)->after('address');
                }
            });
        }

        if (! Schema::hasTable('customer_children')) {
            Schema::create('customer_children', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->date('date_of_birth')->nullable();
                $table->unsignedInteger('age')->nullable();
                $table->string('qr_token', 80)->nullable()->unique();
                $table->string('qr_code_path')->nullable();
                $table->timestamp('qr_generated_at')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('play_bills')) {
            Schema::table('play_bills', function (Blueprint $table) {
                if (! Schema::hasColumn('play_bills', 'invoice_id')) {
                    $table->foreignId('invoice_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
                }

                if (! Schema::hasColumn('play_bills', 'notes')) {
                    $table->text('notes')->nullable()->after('payment_mode');
                }
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (! Schema::hasColumn('invoices', 'play_bill_id')) {
                    $table->foreignId('play_bill_id')->nullable()->after('shipment_id')->constrained('play_bills')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('invoices') && Schema::hasColumn('invoices', 'play_bill_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropConstrainedForeignId('play_bill_id');
            });
        }

        if (Schema::hasTable('play_bills')) {
            Schema::table('play_bills', function (Blueprint $table) {
                if (Schema::hasColumn('play_bills', 'invoice_id')) {
                    $table->dropConstrainedForeignId('invoice_id');
                }

                if (Schema::hasColumn('play_bills', 'notes')) {
                    $table->dropColumn('notes');
                }
            });
        }

        Schema::dropIfExists('customer_children');

        if (Schema::hasTable('customers')) {
            Schema::table('customers', function (Blueprint $table) {
                foreach (['children_count', 'address', 'email'] as $column) {
                    if (Schema::hasColumn('customers', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
