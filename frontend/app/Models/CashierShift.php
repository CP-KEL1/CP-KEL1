<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashierShift extends Model
{
    protected $fillable = [
        'user_id',
        'shift_date',
        'opening_balance',
        'cash_sales',
        'non_cash_sales',
        'total_sales',
        'total_transactions',
        'expected_closing_balance',
        'actual_closing_balance',
        'difference_amount',
        'note',
        'closing_note',
        'status',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
        'shift_date' => 'date',
        'opening_balance' => 'decimal:2',
        'cash_sales' => 'decimal:2',
        'non_cash_sales' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'total_transactions' => 'integer',
        'expected_closing_balance' => 'decimal:2',
        'actual_closing_balance' => 'decimal:2',
        'difference_amount' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
