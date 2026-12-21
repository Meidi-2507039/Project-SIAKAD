<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kuis;
use App\Models\SoalKuis;
use App\Models\HasilKuis;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Krs;
use App\Helpers\AuditHelper;

class KuisController extends Controller
{
    public function dosenIndex()
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();
        $mk = $dosen ? MataKuliah::where('dosen_id', $dosen->id)->get() : collect();

        $kuis = $dosen
            ? Kuis::with(['mataKuliah', 'soal', 'hasil.mahasiswa.user'])
                ->whereHas('mataKuliah', fn($q) => $q->where('dosen_id', $dosen->id))
                ->latest()->get()
            : collect();

        return view('kuis.dosen', compact('mk', 'kuis'));
    }

    public function storeKuis(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'judul'          => 'required|string|max:200',
            'deskripsi'      => 'nullable|string',
            'durasi_menit'   => 'required|integer|min:1|max:180',
        ]);

        $dosen = Dosen::where('user_id', Auth::id())->first();
        $mk = MataKuliah::findOrFail($request->mata_kuliah_id);
        if (!$dosen || (int)$mk->dosen_id !== (int)$dosen->id) {
            abort(403, 'Anda bukan dosen pengampu mata kuliah ini.');
        }

        Kuis::create($request->only('mata_kuliah_id', 'judul', 'deskripsi', 'durasi_menit') + ['is_active' => 1]);
        AuditHelper::log('KUIS_BUAT', 'KUIS', $request->judul);
        return back()->with('success', 'Kuis berhasil dibuat.');
    }

    public function storeSoal(Request $request, $kuisId)
    {
        $kuis = Kuis::with('mataKuliah')->findOrFail($kuisId);
        $dosen = Dosen::where('user_id', Auth::id())->first();
        if (!$dosen || (int)$kuis->mataKuliah->dosen_id !== (int)$dosen->id) {
            abort(403, 'Anda bukan dosen pengampu mata kuliah ini.');
        }

        $request->validate([
            'pertanyaan'    => 'required|string',
            'pilihan_a'     => 'required|string|max:255',
            'pilihan_b'     => 'required|string|max:255',
            'pilihan_c'     => 'required|string|max:255',
            'pilihan_d'     => 'required|string|max:255',
            'jawaban_benar' => 'required|in:A,B,C,D',
        ]);

        SoalKuis::create($request->only('pertanyaan', 'pilihan_a', 'pilihan_b', 'pilihan_c', 'pilihan_d', 'jawaban_benar') + ['kuis_id' => $kuisId]);
        AuditHelper::log('SOAL_TAMBAH', 'KUIS', 'Kuis ID ' . $kuisId);
        return back()->with('success', 'Soal berhasil ditambahkan.');
    }

    public function kerjakan($kuisId)
    {
        $kuis = Kuis::with('soal')->findOrFail($kuisId);
        $mhs = Mahasiswa::where('user_id', Auth::id())->first();

        if (!$mhs || !Krs::where('mahasiswa_id', $mhs->id)->where('mata_kuliah_id', $kuis->mata_kuliah_id)->exists()) {
            abort(403, 'Anda belum mengambil mata kuliah ini.');
        }

        $sudah = HasilKuis::where('kuis_id', $kuisId)->where('mahasiswa_id', $mhs->id)->first();
        if ($sudah) {
            return redirect()->route('kuis.hasil', $kuisId)->with('error', 'Anda sudah mengerjakan kuis ini.');
        }

        return view('kuis.kerjakan', compact('kuis'));
    }

    public function submit(Request $request, $kuisId)
    {
        $kuis = Kuis::with('soal')->findOrFail($kuisId);
        $mhs = Mahasiswa::where('user_id', Auth::id())->first();

        if (!$mhs || !Krs::where('mahasiswa_id', $mhs->id)->where('mata_kuliah_id', $kuis->mata_kuliah_id)->exists()) {
            abort(403, 'Anda belum mengambil mata kuliah ini.');
        }

        $jawaban = $request->input('jawaban', []);
        $benar = 0;
        foreach ($kuis->soal as $s) {
            if (($jawaban[$s->id] ?? null) === $s->jawaban_benar) $benar++;
        }
        $total = max($kuis->soal->count(), 1);
        $skor = round(($benar / $total) * 100, 2);

        HasilKuis::updateOrCreate(
            ['kuis_id' => $kuisId, 'mahasiswa_id' => $mhs->id],
            ['skor' => $skor, 'jawaban_json' => json_encode($jawaban)]
        );

        AuditHelper::log('KUIS_SUBMIT', 'KUIS', 'Kuis ID ' . $kuisId . ' Skor ' . $skor);
        return redirect()->route('kuis.hasil', $kuisId)->with('success', 'Kuis berhasil dikerjakan. Skor: ' . $skor);
    }

    public function hasil($kuisId)
    {
        $kuis = Kuis::with('soal')->findOrFail($kuisId);
        $mhs = Mahasiswa::where('user_id', Auth::id())->first();

        if (!$mhs || !Krs::where('mahasiswa_id', $mhs->id)->where('mata_kuliah_id', $kuis->mata_kuliah_id)->exists()) {
            abort(403, 'Anda belum mengambil mata kuliah ini.');
        }

        $hasil = HasilKuis::where('kuis_id', $kuisId)->where('mahasiswa_id', $mhs->id)->firstOrFail();
        $jawaban = json_decode($hasil->jawaban_json, true) ?? [];

        return view('kuis.hasil', compact('kuis', 'hasil', 'jawaban'));
    }
}