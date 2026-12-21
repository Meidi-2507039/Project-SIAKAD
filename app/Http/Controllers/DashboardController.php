<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Pegawai;
use App\Models\MataKuliah;
use App\Models\Krs;
use App\Models\Jadwal;
use App\Models\PembayaranUkt;
use App\Models\ActivityLog;
use App\Models\Pengumuman;
use App\Models\PmbPendaftar;
use App\Models\PengaturanSistem;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = ['user' => $user];

        $data['pengumuman'] = Pengumuman::with(['user', 'mataKuliah'])
            ->latest()
            ->take(4)
            ->get();

        if ($user->role === 'mahasiswa') {
            $mhs = Mahasiswa::where('user_id', $user->id)->first();
            $data['mahasiswa'] = $mhs;
            $data['krs_count'] = $mhs ? Krs::where('mahasiswa_id', $mhs->id)->count() : 0;
            $data['total_sks'] = $mhs ? Krs::where('krs.mahasiswa_id', $mhs->id)
                ->join('mata_kuliah', 'mata_kuliah.id', '=', 'krs.mata_kuliah_id')
                ->sum('mata_kuliah.sks') : 0;
            $data['ipk'] = $mhs->ipk ?? 0;
            $data['ukt'] = $mhs ? PembayaranUkt::where('mahasiswa_id', $mhs->id)->latest()->first() : null;

            $hariIni = now()->locale('id')->dayName;
            $data['hariIni'] = $hariIni;
            $data['jadwalHariIni'] = $mhs ? Jadwal::with(['mataKuliah.dosen.user'])
                ->where('hari', $hariIni)
                ->whereIn('mata_kuliah_id', Krs::where('mahasiswa_id', $mhs->id)->pluck('mata_kuliah_id'))
                ->orderBy('jam_mulai')
                ->get() : collect();

        } elseif ($user->role === 'dosen') {
            $dosen = Dosen::where('user_id', $user->id)->first();
            $data['dosens'] = $dosen;
            $data['mk_count'] = $dosen ? MataKuliah::where('dosen_id', $dosen->id)->count() : 0;

        } elseif ($user->role === 'super_admin') {
            $data['total_mahasiswa'] = Mahasiswa::count();
            $data['total_dosen'] = Dosen::count();
            $data['total_mk'] = MataKuliah::count();
            $data['total_log'] = ActivityLog::count();
            $data['total_users'] = User::count();
            $data['total_pendaftar'] = PmbPendaftar::count();

        } elseif ($user->role === 'pimpinan') {
            $data['total_mahasiswa'] = Mahasiswa::count();
            $data['total_dosen'] = Dosen::count();
            $data['total_mk'] = MataKuliah::count();
            $data['total_ukt_belum'] = PembayaranUkt::where('status', 'belum_lunas')->count();
            $data['mahasiswa_belum_krs'] = Mahasiswa::whereNotIn('id', Krs::pluck('mahasiswa_id'))->count();
            $data['total_pendaftar'] = PmbPendaftar::count();
            $data['total_log'] = ActivityLog::count();

        } elseif ($user->role === 'admin') {
            $unit = $user->unit;
            $data['unit'] = $unit;

            if ($unit === 'keuangan') {
                $data['total_tagihan'] = PembayaranUkt::count();
                $data['lunas'] = PembayaranUkt::where('status', 'lunas')->count();
                $data['belum_lunas'] = PembayaranUkt::where('status', 'belum_lunas')->count();
                $data['tagihan_pending'] = PembayaranUkt::with('mahasiswa.user')
                    ->where('status', 'belum_lunas')
                    ->latest()
                    ->take(5)
                    ->get();

            } elseif ($unit === 'akademik') {
                $data['buka_krs'] = PengaturanSistem::where('key_name', 'buka_krs')->value('value') == '1';
                $data['buka_nilai'] = PengaturanSistem::where('key_name', 'buka_nilai')->value('value') == '1';
                $data['total_krs'] = Krs::count();
                $data['mahasiswa_aktif'] = Mahasiswa::where('status_akademik', 'aktif')->count();

            } elseif ($unit === 'prodi') {
                $data['total_mk'] = MataKuliah::count();
                $data['total_jadwal'] = Jadwal::count();
                $data['total_dosen'] = Dosen::count();

            } elseif ($unit === 'kepegawaian') {
                $data['total_dosen'] = Dosen::with('user')->get();
                $data['total_pegawai'] = Pegawai::with('user')->get();

            } elseif ($unit === 'pmb') {
                $data['total_pendaftar'] = PmbPendaftar::count();
                $data['lulus'] = PmbPendaftar::where('status_seleksi', 'lulus')->count();
                $data['pending'] = PmbPendaftar::where('status_seleksi', 'pending')->count();
                $data['terbaru'] = PmbPendaftar::latest()->take(5)->get();
            }
        }

        return view('dashboard', $data);
    }
}