
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notify_new_orders')->default(true);
            $table->boolean('notify_low_stock')->default(true);
            $table->boolean('notify_successful_transactions')->default(true);
            $table->boolean('notify_daily_reports')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'notify_new_orders',
                'notify_low_stock',
                'notify_successful_transactions',
                'notify_daily_reports',
            ]);
        });
    }
};
