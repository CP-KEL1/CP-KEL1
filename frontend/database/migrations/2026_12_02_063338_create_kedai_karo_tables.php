
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. KATEGORI MENU
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('status', 20)->default('Aktif');
            $table->timestamps();
        });

        // 2. MENU
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories');

            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('image_path')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->string('availability_status', 20)
                ->default('Tersedia');

            $table->timestamps();
        });

        // 3. MEJA
        Schema::create('dining_tables', function (Blueprint $table) {
            $table->id();
            $table->string('table_number', 20)->unique();
            $table->string('qr_code')->unique();
            $table->timestamps();
        });

        // 4. PESANAN
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 30)->unique();

            $table->foreignId('dining_table_id')
                ->constrained('dining_tables');

            $table->string('session_id', 100);
            $table->dateTime('ordered_at');
            $table->decimal('total_amount', 10, 2);
            $table->string('order_status', 30)
                ->default('Menunggu');

            $table->timestamps();
        });

        // 5. DETAIL PESANAN
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('menu_id')
                ->constrained('menus');

            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->text('note')->nullable();
            $table->decimal('subtotal', 10, 2);

            $table->timestamps();
        });

        // 6. TRANSAKSI
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders');

            $table->dateTime('transaction_at');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method', 30);
            $table->string('payment_status', 30);

            $table->timestamps();
        });

        // 7. RIWAYAT STATUS PESANAN
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('status', 30);
            $table->dateTime('changed_at');

            $table->timestamps();
        });

        // 8. DATA AI
        Schema::create('ai_data', function (Blueprint $table) {
            $table->id();
            $table->string('data_type', 50);
            $table->text('source_description');
            $table->dateTime('recorded_at');

            $table->timestamps();
        });

        // 9. HASIL AI
        Schema::create('ai_results', function (Blueprint $table) {
            $table->id();
            $table->string('result_type', 50);
            $table->json('result_data');
            $table->dateTime('generated_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_results');
        Schema::dropIfExists('ai_data');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('dining_tables');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('categories');
    }
};
