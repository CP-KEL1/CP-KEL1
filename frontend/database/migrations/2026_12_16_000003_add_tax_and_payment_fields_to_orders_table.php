<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal_amount', 10, 2)->nullable()->after('ordered_at');
            $table->decimal('tax_amount', 10, 2)->nullable()->after('subtotal_amount');
            $table->string('payment_method', 30)->nullable()->after('order_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['subtotal_amount', 'tax_amount', 'payment_method']);
        });
    }
};
