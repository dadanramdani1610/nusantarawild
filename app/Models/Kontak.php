<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'kontak';
    protected $primaryKey = 'id_kontak';

    public const CREATED_AT = 'tanggal';
    public const UPDATED_AT = null;

    protected $fillable = ['nama', 'email', 'no_hp', 'subjek', 'kategori', 'pesan'];

    protected $casts = ['tanggal' => 'datetime'];

    public const KATEGORI = [
        'Informasi Destinasi', 'Pemesanan & Tiket', 'Kemitraan', 'Saran & Masukan', 'Lainnya',
    ];
}
