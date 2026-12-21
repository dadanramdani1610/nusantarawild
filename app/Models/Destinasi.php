<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Destinasi extends Model
{
    protected $table = 'destinasi';

    protected $fillable = [
        'nama', 'lokasi', 'kategori', 'harga', 'rating',
        'terbaik_dikunjungi', 'deskripsi', 'foto',
    ];

    protected $casts = ['harga' => 'integer', 'rating' => 'float'];

    public const KATEGORI = ['Pantai', 'Gunung', 'Hutan', 'Bahari', 'Danau', 'Taman Nasional'];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_destinasi', 'id');
    }

    public function scopeFilter($query, ?string $cari, ?string $kategori)
    {
        return $query
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('lokasi', 'like', "%{$cari}%")))
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori));
    }

    public function getHargaRpAttribute(): string
    {
        return Fmt::rupiah($this->harga);
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('images/destinasi/' . $this->foto))) {
            return asset('images/destinasi/' . $this->foto);
        }
        return asset('images/site/placeholder.svg');
    }

    /** Label rentang harga untuk kartu di halaman daftar. */
    public function getLabelHargaAttribute(): array
    {
        if ($this->harga < 300000) return ['Budget Friendly', 'bg-green-100 text-green-700'];
        if ($this->harga < 800000) return ['Mid Range', 'bg-amber-100 text-amber-700'];
        return ['Premium', 'bg-rose-100 text-rose-700'];
    }

    /** Badge berdasarkan rating (dipakai di beranda & detail). */
    public function getBadgeRatingAttribute(): ?array
    {
        if ($this->rating >= 4.9) return ['Top Pick', 'bg-amber-400 text-amber-950'];
        if ($this->rating >= 4.7) return ['Populer', 'bg-orange-500 text-white'];
        return null;
    }
}
