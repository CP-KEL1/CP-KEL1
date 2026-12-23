<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ActivityNotification extends Model
{
    protected $table = 'activity_notifications';

    protected $fillable = [
        'actor_role',
        'actor_name',
        'target_role',
        'category',
        'action',
        'title',
        'message',
        'reference_type',
        'reference_id',
        'metadata',
        'is_read_owner',
        'is_read_kasir',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_read_owner' => 'boolean',
        'is_read_kasir' => 'boolean',
    ];

    public function scopeForOwner(Builder $query): Builder
    {
        return $query->whereIn('target_role', ['All', 'Owner'])
            ->where('category', 'stok_menipis');
    }

    public function scopeForKasir(Builder $query): Builder
    {
        return $query->whereIn('target_role', ['All', 'Kasir'])
            ->where(function (Builder $q) {
                $q->where(function (Builder $sub) {
                    $sub->where('category', 'pesanan')
                        ->where('action', 'checkout');
                })->orWhere(function (Builder $sub) {
                    $sub->where('category', 'transaksi')
                        ->where(function (Builder $tx) {
                            $tx->where('action', 'payment_success')
                                ->orWhere(function (Builder $legacy) {
                                    $legacy->where('action', 'payment')
                                        ->where('message', 'like', '%(Berhasil)%');
                                });
                        });
                });
            });
    }

    public function scopePriceUpdates(Builder $query): Builder
    {
        return $query->where('category', 'update_harga');
    }

    public function icon(): string
    {
        return match ($this->category) {
            'crud_kategori' => '📂',
            'crud_menu' => '🍽️',
            'update_harga' => '🏷️',
            'update_stok' => '📦',
            'stok_menipis' => '⚠️',
            'crud_meja' => '📱',
            'pesanan' => '🛍️',
            'transaksi' => '💳',
            'keranjang' => '🛒',
            'pengaturan' => '⚙️',
            'laporan' => '📋',
            'auth' => '🔐',
            'crud_pengguna' => '👥',
            default => '🔔',
        };
    }
}
