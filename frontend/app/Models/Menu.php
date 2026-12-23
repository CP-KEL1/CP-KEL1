<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'variants',
        'addons',
        'price',
        'previous_price',
        'price_updated_at',
        'image_path',
        'stock',
        'availability_status',
    ];

    protected $casts = [
        'variants' => 'array',
        'addons' => 'array',
        'price' => 'decimal:2',
        'previous_price' => 'decimal:2',
        'price_updated_at' => 'datetime',
    ];

    public function normalizedVariants(): array
    {
        $raw = is_array($this->variants) ? $this->variants : [];
        $result = [];
        $seen = [];

        foreach ($raw as $item) {
            if (!is_string($item)) {
                continue;
            }

            $trimmed = trim($item);
            if ($trimmed === '') {
                continue;
            }

            $key = mb_strtolower($trimmed);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $result[] = $trimmed;
        }

        return array_values($result);
    }

    public function defaultCategoryVariants(): array
    {
        $catName = strtolower($this->category?->name ?? '');

        if (str_contains($catName, 'minum') || str_contains($catName, 'kopi') || str_contains($catName, 'teh') || str_contains($catName, 'jus')) {
            return ['Dingin (Es)', 'Panas / Hangat', 'Sedikit Es', 'Tanpa Gula'];
        }

        if (str_contains($catName, 'mie') || str_contains($catName, 'bihun') || str_contains($catName, 'kwetiau')) {
            return ['Goreng', 'Kuah', 'Tidak Pedas', 'Pedas'];
        }

        return ['Tidak Pedas', 'Sedang', 'Pedas', 'Sangat Pedas'];
    }

    public function resolvedVariants(): array
    {
        $custom = $this->normalizedVariants();

        return !empty($custom) ? $custom : $this->defaultCategoryVariants();
    }

    public function normalizedAddons(): array
    {
        $raw = is_array($this->addons) ? $this->addons : [];
        $result = [];
        $seen = [];

        foreach ($raw as $item) {
            if (!is_array($item)) {
                continue;
            }

            $name = isset($item['name']) && is_string($item['name']) ? trim($item['name']) : '';
            if ($name === '') {
                continue;
            }

            $key = mb_strtolower($name);
            if (isset($seen[$key])) {
                continue;
            }

            $price = isset($item['price']) && is_numeric($item['price'])
                ? max(0, (int) round((float) $item['price']))
                : 0;

            $seen[$key] = true;
            $result[] = [
                'name' => mb_substr($name, 0, 60),
                'price' => $price,
            ];
        }

        return array_values(array_slice($result, 0, 20));
    }

    public function addonsDisabled(): bool
    {
        return is_array($this->addons) && count($this->addons) === 0;
    }

    public function defaultCategoryAddons(): array
    {
        $catName = strtolower($this->category?->name ?? '');

        if (str_contains($catName, 'minum') || str_contains($catName, 'kopi') || str_contains($catName, 'teh') || str_contains($catName, 'jus')) {
            return [
                ['name' => 'Extra Es', 'price' => 1000],
                ['name' => 'Tambah Susu', 'price' => 3000],
                ['name' => 'Jelly / Topping', 'price' => 4000],
            ];
        }

        if (str_contains($catName, 'mie') || str_contains($catName, 'bihun') || str_contains($catName, 'kwetiau')) {
            return [
                ['name' => 'Telur', 'price' => 3000],
                ['name' => 'Sosis', 'price' => 4000],
                ['name' => 'Bakso', 'price' => 4000],
                ['name' => 'Kerupuk', 'price' => 2000],
            ];
        }

        return [
            ['name' => 'Telur', 'price' => 3000],
            ['name' => 'Sosis', 'price' => 4000],
            ['name' => 'Nasi Tambah', 'price' => 5000],
            ['name' => 'Kerupuk', 'price' => 2000],
        ];
    }

    public function resolvedAddons(): array
    {
        if ($this->addonsDisabled()) {
            return [];
        }

        $custom = $this->normalizedAddons();

        return !empty($custom) ? $custom : $this->defaultCategoryAddons();
    }

    public function addonPriceMap(): array
    {
        $map = [];

        foreach ($this->resolvedAddons() as $addon) {
            $map[$addon['name']] = (int) $addon['price'];
        }

        return $map;
    }

    public function hasRecentPriceUpdate(int $days = 7): bool
    {
        return $this->previous_price !== null
            && abs((float) $this->previous_price - (float) $this->price) > 0.001
            && $this->price_updated_at !== null
            && $this->price_updated_at->gte(now()->subDays($days));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'menu_id');
    }
}
