<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = ['nama', 'tahun_ajaran', 'wali_id', 'kuota'];

    public function wali()
    {
        return $this->belongsTo(User::class, 'wali_id');
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function scopeAkses($query, User $user)
    {
        return $user->isAdmin() ? $query : $query->where('wali_id', $user->id);
    }
}