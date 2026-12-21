<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Krs;
use App\Models\Jadwal;
use App\Models\PembayaranUkt;
use App\Models\ActivityLog;
use App\Models\Pengumuman;
use App\Models\Nilai;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\Presensi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = ['user' => $user];

        // Ambil pengumuman terbaru untuk Notice Board
        $data['pengumuman'] = Pengumuman::with(['user', 'mataKuliah'])
            ->latest()
            ->take(4)
            ->get();

        // Kalender: ambil jadwal 7 hari ke depan / jadwal per hari untuk ditampilkan
        $data['jadwalMingguan'] = Jadwal::with(['mataKuliah.dosen.user'])
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        if ($user->role === 'mahasiswa') {
            $mhs = Mahasiswa::where('user_id', $user->id)->first();
            $data['mahasiswa'] = $mhs;

            $krs = $mhs ? Krs::with(['mataKuliah', 'presensi', 'nilai'])
                ->where('mahasiswa_id', $mhs->id)->get() : collect();

            $data['krs_count'] = $krs->count();
            $data['total_sks'] = $krs->sum(fn($k) => $k->mataKuliah->sks ?? 0);

            // Hitung rata-rata IPK sederhana dari nilai yang sudah keluar
            $data['ipk'] = $mhs->ipk ?? 0;

            // Hitung kehadiran keseluruhan
            $totalSesi = 0;
            $totalHadir = 0;
            foreach ($krs as $k) {
                $jumlahJadwal = max($k->mataKuliah->jadwal->count() ?? 1, 1);
                $totalSesi += $jumlahJadwal * 16;
                $totalHadir += $k->presensi->where('status', 'hadir')->count();
            }
            $data['persen_hadir'] = $totalSesi > 0 ? round(($totalHadir / $totalSesi) * 100) : 0;

            // UKT
            $data['ukt'] = $mhs ? PembayaranUkt::where('mahasiswa_id', $mhs->id)->latest()->first() : null;

            // Jadwal kuliah hari ini
            $hariIni = now()->locale('id')->dayName;
            $data['hariIni'] = $hariIni;
            $data['jadwalHariIni'] = $krs->count() > 0
                ? Jadwal::with(['mataKuliah.dosen.user'])
                    ->where('hari', $hariIni)
                    ->whereIn('mata_kuliah_id', $krs->pluck('mata_kuliah_id'))
                    ->orderBy('jam_mulai')
                    ->get()
                : collect();

        } elseif ($user->role === 'dosen') {
            $dosen = Dosen::where('user_id', $user->id)->first();
            $data['dosens'] = $dosen;

            $mk = $dosen ? MataKuliah::with(['krs', 'materi', 'tugas'])->where('dosen_id', $dosen->id)->get() : collect();
            $data['mk_count'] = $mk->count();
            $data['total_mahasiswa_diampu'] = $mk->sum(fn($m) => $m->krs->count());
            $data['total_materi'] = $mk->sum(fn($m) => $m->materi->count());
            $data['total_tugas'] = $mk->sum(fn($m) => $m->tugas->count());

        } elseif (in_array($user->role, ['super_admin', 'admin', 'pimpinan'])) {
            $data['total_mahasiswa'] = Mahasiswa::count();
            $data['total_dosen'] = Dosen::count();
            $data['total_mk'] = MataKuliah::count();
            $data['total_log'] = ActivityLog::count();
            $data['ukt_belum_lunas'] = PembayaranUkt::where('status', 'belum_lunas')->count();
        }

        return view('dashboard', $data);
    }
}