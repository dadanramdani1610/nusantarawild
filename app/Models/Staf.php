<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staf extends Model
{
    protected $table = 'staf';
    protected $primaryKey = 'id_staf';
    public $timestamps = false;

    protected $fillable = ['nama_staf', 'jabatan', 'email', 'no_hp', 'foto', 'deskripsi'];

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto && file_exists(public_path('images/staf/' . $this->foto))) {
            return asset('images/staf/' . $this->foto);
        }
        return null;
    }

    public function getInisialAttribute(): string
    {
        return mb_strtoupper(mb_substr(trim($this->nama_staf), 0, 1));
    }
}
