<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = ['nama', 'email', 'no_hp', 'provinsi', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_user', 'id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getNamaDepanAttribute(): string
    {
        return explode(' ', trim($this->nama))[0];
    }
}
