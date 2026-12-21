<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Krs;
use App\Models\PembayaranUkt;
use App\Models\PengaturanSistem;
use App\Helpers\AuditHelper;

class KrsController extends Controller
{
    public function index()
    {
        $mhs = Mahasiswa::where('user_id', Auth::id())->first();
        $ukt = $mhs ? PembayaranUkt::where('mahasiswa_id', $mhs->id)->latest()->first() : null;
        $krs = $mhs ? Krs::with('mataKuliah')->where('mahasiswa_id', $mhs->id)->get() : collect();
        $mk  = MataKuliah::all();
        $bukaKrs = PengaturanSistem::where('key_name', 'buka_krs')->value('value') == '1';

        return view('krs.index', compact('mhs', 'ukt', 'krs', 'mk', 'bukaKrs'));
    }

    public function store(Request $request)
    {
        $mhs = Mahasiswa::where('user_id', Auth::id())->first();
        if (!$mhs) abort(403);

        if (PengaturanSistem::where('key_name', 'buka_krs')->value('value') !== '1') {
            AuditHelper::log('KRS_BLOCKED_SCHEDULE', 'KRS', 'Mencoba isi KRS saat ditutup');
            return back()->with('error', 'Pengisian KRS sedang ditutup oleh Admin Akademik.');
        }

        $ukt = PembayaranUkt::where('mahasiswa_id', $mhs->id)->latest()->first();
        if (!$ukt || $ukt->status !== 'lunas') {
            AuditHelper::log('KRS_BLOCKED_UKT', 'KRS', 'UKT belum lunas');
            return back()->with('error', 'Akses ditolak: UKT belum lunas!');
        }

        $request->validate(['mata_kuliah_id' => 'required|exists:mata_kuliah,id']);

        Krs::firstOrCreate([
            'mahasiswa_id'    => $mhs->id,
            'mata_kuliah_id'  => $request->mata_kuliah_id,
            'tahun_akademik'  => '2026/2027 Ganjil',
            'semester_tempuh' => 3,
            'status'          => 'draft',
        ]);

        AuditHelper::log('KRS_ADD', 'KRS', 'Tambah MK ID ' . $request->mata_kuliah_id);
        return back()->with('success', 'Mata kuliah ditambahkan ke KRS.');
    }
}