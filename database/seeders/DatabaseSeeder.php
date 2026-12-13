<?php

namespace Database\Seeders;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator', 'email' => 'admin@sekolah.test',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        $guru1 = User::create([
            'name' => 'Budi Santoso, S.Pd', 'email' => 'guru1@sekolah.test',
            'password' => Hash::make('password'), 'role' => 'guru', 'telepon' => '081234567890',
        ]);
        $guru2 = User::create([
            'name' => 'Siti Rahma, S.Pd', 'email' => 'guru2@sekolah.test',
            'password' => Hash::make('password'), 'role' => 'guru', 'telepon' => '081298765432',
        ]);

        $daftarKelas = [
            ['X IPA 1', $guru1], ['X IPS 1', $guru2], ['XI IPA 1', $guru1],
        ];

        $faker = \Faker\Factory::create('id_ID');
        $nis   = 2026001;

        foreach ($daftarKelas as [$nama, $wali]) {
            $kelas = Kelas::create(['nama' => $nama, 'tahun_ajaran' => '2026/2027', 'wali_id' => $wali->id]);

            for ($i = 0; $i < 10; $i++) {
                $jk    = $faker->randomElement(['L', 'P']);
                $siswa = Siswa::create([
                    'kelas_id'      => $kelas->id,
                    'nis'           => (string) $nis++,
                    'nama'          => $jk === 'L' ? $faker->name('male') : $faker->name('female'),
                    'jenis_kelamin' => $jk,
                    'telepon_wali'  => '08' . $faker->numerify('##########'),
                ]);

                // Data kehadiran 35 hari terakhir (hari kerja saja)
                $batch = [];
                for ($d = 0; $d <= 35; $d++) {
                    $tgl = Carbon::today()->subDays($d);
                    if ($tgl->isWeekend()) {
                        continue;
                    }
                    $r = random_int(1, 100);
                    $status = $r <= 84 ? 'hadir' : ($r <= 90 ? 'sakit' : ($r <= 94 ? 'izin' : 'alpa'));
                    $batch[] = [
                        'siswa_id' => $siswa->id, 'tanggal' => $tgl->toDateString(), 'status' => $status,
                        'keterangan' => null, 'dicatat_oleh' => $wali->id,
                        'created_at' => now(), 'updated_at' => now(),
                    ];
                }
                Kehadiran::insert($batch);
            }
        }
    }
}
