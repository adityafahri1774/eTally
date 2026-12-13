<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'telepon'];

    protected $hidden = ['password', 'remember_token'];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'wali_id');
    }

    /** Admin boleh semua kelas; guru hanya kelas yang dia walikan. */
    public function bolehAkses(int $kelasId): bool
    {
        return $this->isAdmin() || Kelas::where('id', $kelasId)->where('wali_id', $this->id)->exists();
    }
}
