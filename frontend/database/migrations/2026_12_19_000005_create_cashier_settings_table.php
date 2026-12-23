<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cashier_settings')) {
            Schema::create('cashier_settings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

                // Struk
                $table->string('paper_size', 10)->default('80mm');
                $table->string('receipt_header_title', 100)->default('Kedai Karo New');
                $table->string('receipt_header_address', 255)->nullable();
                $table->string('receipt_header_phone', 30)->nullable();
                $table->string('receipt_footer_text', 255)->default('Terima kasih atas pembelian Anda!');
                $table->boolean('show_logo_on_receipt')->default(true);
                $table->boolean('show_cashier_name')->default(true);
                $table->boolean('show_customer_name')->default(true);
                $table->boolean('show_kitchen_notes')->default(true);
                $table->string('default_receipt_type', 20)->default('pelanggan');
                $table->boolean('auto_print_receipt')->default(false);
                $table->unsignedTinyInteger('print_copies')->default(1);

                // Bluetooth / Printer Thermal
                $table->string('printer_connection', 20)->default('browser');
                $table->string('bluetooth_device_name', 120)->nullable();
                $table->string('bluetooth_device_id', 120)->nullable();
                $table->unsignedTinyInteger('escpos_char_width')->default(32);
                $table->boolean('auto_cut_paper')->default(true);
                $table->boolean('open_cash_drawer')->default(false);

                // Notifikasi & Suara
                $table->boolean('sound_enabled')->default(true);
                $table->boolean('toast_enabled')->default(true);
                $table->unsignedTinyInteger('poll_interval_seconds')->default(4);

                // Operasional Shift
                $table->decimal('default_opening_balance', 12, 2)->default(0);
                $table->boolean('require_closing_note_on_diff')->default(false);
                $table->boolean('confirm_before_closing')->default(true);

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cashier_settings');
    }
};
