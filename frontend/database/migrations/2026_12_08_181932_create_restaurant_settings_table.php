
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_settings', function (Blueprint $table) {
            $table->id();

            // PROFIL RESTORAN
            $table->string('restaurant_name')->default('KEDAI KARO');
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('logo')->nullable();

            // JAM OPERASIONAL
            $table->time('opening_time')->nullable();
            $table->time('closing_time')->nullable();

            // HARI OPERASIONAL
            $table->json('operating_days')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_settings');
    }
};
