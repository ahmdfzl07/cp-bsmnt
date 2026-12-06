<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'logo_path',
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'hero_image_path',
        'about_title',
        'about_description',
        'about_image_path',
        'vision',
        'mission',
        'years_experience',
        'projects_completed',
        'hardware_sold',
        'clients_count',
        'phone',
        'whatsapp',
        'email',
        'address',
        'business_hours',
        'footer_text',
    ];

    /**
     * Retrieve the singleton company settings record, or return defaults if none exists yet.
     */
    public static function current(): self
    {
        return static::first() ?? new static([
            'company_name' => 'NexaCore Solusi Teknologi',
            'tagline' => 'System Development & Enterprise Hardware Partner',
            'hero_badge' => 'Solusi Digital & Infrastruktur IT Terpadu',
            'hero_title' => 'Bangun Sistem Bisnis Andal & Lengkapi Infrastruktur Hardware Anda',
            'hero_subtitle' => 'Kami membantu perusahaan merancang sistem informasi kustom, aplikasi web & mobile, sekaligus menyediakan perangkat keras enterprise bergaransi resmi.',
            'about_title' => 'Satu Mitra untuk Perangkat Lunak dan Perangkat Keras Bisnis Anda',
            'about_description' => 'Kami adalah perusahaan teknologi informasi yang menggabungkan keahlian rekayasa perangkat lunak kustom dengan pengadaan serta instalasi hardware berkualitas tinggi.',
            'vision' => 'Menjadi mitra transformasi digital dan infrastruktur IT paling tepercaya bagi perusahaan di Indonesia.',
            'mission' => 'Menghadirkan sistem yang skalabel, aman, dan mudah digunakan serta menyediakan hardware resmi dengan layanan purna jual yang responsif.',
            'years_experience' => 8,
            'projects_completed' => 140,
            'hardware_sold' => 3200,
            'clients_count' => 95,
            'phone' => '+62 21 5550 8899',
            'whatsapp' => '6281234567890',
            'email' => 'hello@nexacore.id',
            'address' => 'Jl. Jend. Sudirman Kav. 45, Jakarta Selatan',
            'business_hours' => 'Senin - Jumat, 08:30 - 17:30 WIB',
            'footer_text' => 'Solusi Pembuatan Sistem & Penjualan Hardware Terpercaya.',
        ]);
    }
}
