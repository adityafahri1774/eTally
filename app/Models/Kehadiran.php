<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $table = 'kehadiran';

    public const STATUS = [
        'hadir' => 'Hadir',
        'sakit' => 'Sakit',
        'izin'  => 'Izin',
        'alpa'  => 'Alpa',
    ];

    public const BADGE = [
        'hadir' => 'bg-green-100 text-green-700',
        'sakit' => 'bg-yellow-100 text-yellow-700',
        'izin'  => 'bg-blue-100 text-blue-700',
        'alpa'  => 'bg-red-100 text-red-700',
    ];

    protected $fillable = ['siswa_id', 'tanggal', 'status', 'keterangan', 'bukti', 'dicatat_oleh'];

    protected $casts = ['tanggal' => 'date'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function scopeAkses($query, User $user)
    {
        return $user->isAdmin()
            ? $query
            : $query->whereHas('siswa', fn ($s) => $s->akses($user));
    }

    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti ? asset('storage/' . $this->bukti) : null;
    }
}
