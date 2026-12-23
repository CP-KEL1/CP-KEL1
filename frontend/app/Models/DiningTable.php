<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiningTable extends Model
{
    protected $table = 'dining_tables';

    protected $fillable = [
        'table_number',
        'qr_code',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'dining_table_id');
    }
}
