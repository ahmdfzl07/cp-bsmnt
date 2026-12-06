<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Hardware extends Model
{
    protected $table = 'hardwares';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'brand',
        'sku',
        'price',
        'stock_status',
        'warranty',
        'short_description',
        'description',
        'specifications',
        'image_path',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'specifications' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function stockLabel(): string
    {
        return match ($this->stock_status) {
            'in_stock' => 'Tersedia',
            'pre_order' => 'Pre-Order',
            'out_of_stock' => 'Stok Habis',
            default => 'Tersedia',
        };
    }
}
