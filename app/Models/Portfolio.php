<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'client_name',
        'category',
        'summary',
        'description',
        'tech_stack',
        'completed_year',
        'image_path',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'system' => 'Pembuatan Sistem',
            'hardware' => 'Pengadaan Hardware',
            'hybrid' => 'Sistem + Hardware',
            default => 'Proyek Teknologi',
        };
    }
}
