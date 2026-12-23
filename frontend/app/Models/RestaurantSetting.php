<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantSetting extends Model
{
    protected $fillable = [
        'restaurant_name',
        'address',
        'phone',
        'logo',
        'opening_time',
        'closing_time',
        'operating_days',
    ];

    protected $casts = [
        'operating_days' => 'array',
    ];
}
