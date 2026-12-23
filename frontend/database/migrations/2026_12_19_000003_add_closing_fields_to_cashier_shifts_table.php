<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cashier_shifts')) {
            return;
        }

        Schema::table('cashier_shifts', function (Blueprint $table) {
            if (!Schema::hasColumn('cashier_shifts', 'cash_sales')) {
                $table->decimal('cash_sales', 12, 2)->default(0)->after('opening_balance');
            }
            if (!Schema::hasColumn('cashier_shifts', 'non_cash_sales')) {
                $table->decimal('non_cash_sales', 12, 2)->default(0)->after('cash_sales');
            }
            if (!Schema::hasColumn('cashier_shifts', 'total_sales')) {
                $table->decimal('total_sales', 12, 2)->default(0)->after('non_cash_sales');
            }
            if (!Schema::hasColumn('cashier_shifts', 'total_transactions')) {
                $table->unsignedInteger('total_transactions')->default(0)->after('total_sales');
            }
            if (!Schema::hasColumn('cashier_shifts', 'expected_closing_balance')) {
                $table->decimal('expected_closing_balance', 12, 2)->default(0)->after('total_transactions');
            }
            if (!Schema::hasColumn('cashier_shifts', 'actual_closing_balance')) {
                $table->decimal('actual_closing_balance', 12, 2)->nullable()->after('expected_closing_balance');
            }
            if (!Schema::hasColumn('cashier_shifts', 'difference_amount')) {
                $table->decimal('difference_amount', 12, 2)->nullable()->after('actual_closing_balance');
            }
            if (!Schema::hasColumn('cashier_shifts', 'closing_note')) {
                $table->string('closing_note', 255)->nullable()->after('note');
            }
            if (!Schema::hasColumn('cashier_shifts', 'status')) {
                $table->string('status', 20)->default('open')->after('closing_note');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('cashier_shifts')) {
            return;
        }

        $columns = [
            'cash_sales',
            'non_cash_sales',
            'total_sales',
            'total_transactions',
            'expected_closing_balance',
            'actual_closing_balance',
            'difference_amount',
            'closing_note',
            'status',
        ];

        $existing = array_filter($columns, fn ($col) => Schema::hasColumn('cashier_shifts', $col));

        if (!empty($existing)) {
            Schema::table('cashier_shifts', function (Blueprint $table) use ($existing) {
                $table->dropColumn(array_values($existing));
            });
        }
    }
};
