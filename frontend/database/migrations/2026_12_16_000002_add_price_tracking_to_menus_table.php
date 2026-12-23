<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->decimal('previous_price', 10, 2)->nullable()->after('price');
            $table->timestamp('price_updated_at')->nullable()->after('previous_price');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['previous_price', 'price_updated_at']);
        });
    }
};
