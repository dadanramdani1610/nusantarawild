<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'booking';
    protected $primaryKey = 'id_booking';

    protected $fillable = [
        'kode_booking', 'id_user', 'id_destinasi', 'lokasi', 'nama_pemesan', 'email',
        'tanggal_kunjungan', 'jumlah_orang', 'metode_pembayaran', 'catatan',
        'total_harga', 'status',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'jumlah_orang' => 'integer',
        'total_harga' => 'integer',
    ];

    public const STATUS = ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'];
    public const METODE = ['Transfer Bank', 'QRIS', 'Virtual Account', 'Kartu Kredit'];

    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'id_destinasi', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function getTotalRpAttribute(): string
    {
        return Fmt::rupiah($this->total_harga);
    }

    public static function buatKode(): string
    {
        do {
            $kode = 'NW' . strtoupper(\Illuminate\Support\Str::random(6));
        } while (static::where('kode_booking', $kode)->exists());

        return $kode;
    }
}
