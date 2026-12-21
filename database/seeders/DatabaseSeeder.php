<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Pegawai;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan password semua akun demo = password123 (hash valid)
        User::query()->update(['password' => Hash::make('password123')]);

        // Pastikan profil ada
        $meidi = User::where('username', 'mhs_meidi')->first();
        if ($meidi && !Mahasiswa::where('user_id', $meidi->id)->exists()) {
            Mahasiswa::create([
                'user_id' => $meidi->id, 'nim' => '2507039', 'nik' => '3273010101010001',
                'prodi' => 'D4 Sistem Informasi Kota Cerdas', 'jurusan' => 'Teknik Informatika',
                'angkatan' => 2025, 'kelas' => 'SIKC 2B', 'status_akademik' => 'aktif',
            ]);
        }

        $najwa = User::where('username', 'mhs_najwa')->first();
        if ($najwa && !Mahasiswa::where('user_id', $najwa->id)->exists()) {
            Mahasiswa::create([
                'user_id' => $najwa->id, 'nim' => '2507084', 'nik' => '3273010101010003',
                'prodi' => 'D4 Sistem Informasi Kota Cerdas', 'jurusan' => 'Teknik Informatika',
                'angkatan' => 2025, 'kelas' => 'SIKC 2B', 'status_akademik' => 'aktif',
            ]);
        }

        $dewi = User::where('username', 'mhs_dewi')->first();
        if ($dewi && !Mahasiswa::where('user_id', $dewi->id)->exists()) {
            Mahasiswa::create([
                'user_id' => $dewi->id, 'nim' => '2507096', 'nik' => '3273010101010002',
                'prodi' => 'D4 Sistem Informasi Kota Cerdas', 'jurusan' => 'Teknik Informatika',
                'angkatan' => 2025, 'kelas' => 'SIKC 2B', 'status_akademik' => 'aktif',
            ]);
        }

        $diana = User::where('username', 'mhs_diana')->first();
        if ($diana && !Mahasiswa::where('user_id', $diana->id)->exists()) {
            Mahasiswa::create([
                'user_id' => $diana->id, 'nim' => '2507049', 'nik' => '3273010101010004',
                'prodi' => 'D4 Sistem Informasi Kota Cerdas', 'jurusan' => 'Teknik Informatika',
                'angkatan' => 2025, 'kelas' => 'SIKC 2B', 'status_akademik' => 'aktif',
            ]);
        }

        $ali = User::where('username', 'dosen_ali')->first();
        if ($ali && !Dosen::where('user_id', $ali->id)->exists()) {
            Dosen::create([
                'user_id' => $ali->id, 'nidn' => '0011223344',
                'bidang_keahlian' => 'Pemrograman Web Lanjut',
                'prodi' => 'D4 Sistem Informasi Kota Cerdas',
            ]);
        }

        $burjulius = User::where('username', 'dosen_burjulius')->first();
        if ($burjulius && !Dosen::where('user_id', $burjulius->id)->exists()) {
            Dosen::create([
                'user_id' => $burjulius->id, 'nidn' => '0055667788',
                'bidang_keahlian' => 'Keamanan Sistem Informasi',
                'prodi' => 'D4 Sistem Informasi Kota Cerdas',
            ]);
        }
    }
}