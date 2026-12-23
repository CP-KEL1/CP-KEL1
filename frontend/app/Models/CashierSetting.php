<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class CashierSetting extends Model
{
    protected $fillable = [
        'user_id',
        'paper_size',
        'receipt_header_title',
        'receipt_header_address',
        'receipt_header_phone',
        'receipt_footer_text',
        'show_logo_on_receipt',
        'show_cashier_name',
        'show_customer_name',
        'show_kitchen_notes',
        'default_receipt_type',
        'auto_print_receipt',
        'print_copies',
        'printer_connection',
        'bluetooth_device_name',
        'bluetooth_device_id',
        'escpos_char_width',
        'auto_cut_paper',
        'open_cash_drawer',
        'sound_enabled',
        'toast_enabled',
        'poll_interval_seconds',
        'default_opening_balance',
        'require_closing_note_on_diff',
        'confirm_before_closing',
    ];

    protected $casts = [
        'show_logo_on_receipt' => 'boolean',
        'show_cashier_name' => 'boolean',
        'show_customer_name' => 'boolean',
        'show_kitchen_notes' => 'boolean',
        'auto_print_receipt' => 'boolean',
        'print_copies' => 'integer',
        'escpos_char_width' => 'integer',
        'auto_cut_paper' => 'boolean',
        'open_cash_drawer' => 'boolean',
        'sound_enabled' => 'boolean',
        'toast_enabled' => 'boolean',
        'poll_interval_seconds' => 'integer',
        'default_opening_balance' => 'decimal:2',
        'require_closing_note_on_diff' => 'boolean',
        'confirm_before_closing' => 'boolean',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'paper_size' => '80mm',
            'receipt_header_title' => 'Kedai Karo New',
            'receipt_header_address' => 'Jl. Raya Kledokan No. 23, Caturtunggal, Depok, Sleman, DIY',
            'receipt_header_phone' => null,
            'receipt_footer_text' => 'Terima kasih atas pembelian Anda!',
            'show_logo_on_receipt' => true,
            'show_cashier_name' => true,
            'show_customer_name' => true,
            'show_kitchen_notes' => true,
            'default_receipt_type' => 'pelanggan',
            'auto_print_receipt' => false,
            'print_copies' => 1,
            'printer_connection' => 'browser',
            'bluetooth_device_name' => null,
            'bluetooth_device_id' => null,
            'escpos_char_width' => 32,
            'auto_cut_paper' => true,
            'open_cash_drawer' => false,
            'sound_enabled' => true,
            'toast_enabled' => true,
            'poll_interval_seconds' => 4,
            'default_opening_balance' => 0,
            'require_closing_note_on_diff' => false,
            'confirm_before_closing' => true,
        ];
    }

    public static function forUser(?User $user): self
    {
        $defaults = self::defaultAttributes();

        if (!$user || !Schema::hasTable('cashier_settings')) {
            return new self($defaults);
        }

        return self::firstOrCreate(
            ['user_id' => $user->id],
            $defaults
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
