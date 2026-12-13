<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = ['kelas_id', 'nis', 'nama', 'jenis_kelamin', 'telepon_wali', 'foto'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }

    public function scopeAkses($query, User $user)
    {
        return $user->isAdmin()
            ? $query
            : $query->whereHas('kelas', fn ($k) => $k->where('wali_id', $user->id));
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    /** Link WhatsApp ke wali murid dengan pesan terisi otomatis (notifikasi). */
    public function waLink(string $pesan): ?string
    {
        $nomor = preg_replace('/\D+/', '', (string) $this->telepon_wali);
        if ($nomor === '') {
            return null;
        }
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
    }
}
