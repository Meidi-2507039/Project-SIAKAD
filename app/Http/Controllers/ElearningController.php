<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Krs;
use App\Models\Presensi;
use App\Models\Kuis;
use App\Helpers\AuditHelper;

class ElearningController extends Controller
{
    public function index()
    {
        $mhs = Mahasiswa::where('user_id', Auth::id())->first();

        $krs = $mhs
            ? Krs::with([
                'mataKuliah.dosen.user',
                'mataKuliah.jadwal',
                'mataKuliah.materi',
                'mataKuliah.tugas',
                'mataKuliah.kuis',
                'presensi',
            ])->where('mahasiswa_id', $mhs->id)->get()
            : collect();

        // Hitung statistik kehadiran & label jadwal untuk tiap kartu MK
        $krs->each(function ($item) {
            // Total sesi = jumlah jadwal * 16 pertemuan
            $jumlahJadwal = max($item->mataKuliah->jadwal->count(), 1);
            $item->total_sesi = $jumlahJadwal * 16;

            // Jumlah hadir berdasarkan presensi mahasiswa ini
            $item->hadir_sesi = $item->presensi->where('status', 'hadir')->count();
            $item->persen_hadir = $item->total_sesi > 0
                ? round(($item->hadir_sesi / $item->total_sesi) * 100)
                : 0;

            // Susun teks jadwal: "Rabu, 13:30 - 16:00 WIB dan 1 lainnya"
            $jadwals = $item->mataKuliah->jadwal;
            if ($jadwals->count() > 0) {
                $first = $jadwals->first();
                $jamMulai = substr($first->jam_mulai, 0, 5);
                $jamSelesai = substr($first->jam_selesai, 0, 5);
                $label = "{$first->hari}, {$jamMulai} - {$jamSelesai} WIB";
                $sisa = $jadwals->count() - 1;
                if ($sisa > 0) {
                    $label .= " dan {$sisa} lainnya";
                }
                $item->label_jadwal = $label;
            } else {
                $item->label_jadwal = 'Jadwal belum tersedia';
            }
        });

        return view('elearning.index', compact('krs'));
    }

    public function show($krsId)
    {
        $krs = Krs::with([
            'mataKuliah.dosen.user',
            'mataKuliah.jadwal',
            'mataKuliah.materi',
            'mataKuliah.tugas.pengumpulan',
            'mataKuliah.kuis',
            'presensi',
        ])->findOrFail($krsId);

        $mhs = Mahasiswa::where('user_id', Auth::id())->first();
        if (!$mhs || $krs->mahasiswa_id !== $mhs->id) {
            abort(403, 'Akses ditolak.');
        }

        $jumlahJadwal = max($krs->mataKuliah->jadwal->count(), 1);
        $krs->total_sesi = $jumlahJadwal * 16;

        return view('elearning.matakuliah', compact('krs'));
    }

    public function downloadMateri($materiId)
    {
        $materi = Materi::findOrFail($materiId);
        $user = Auth::user();

        $allowed = false;
        if ($user->role === 'dosen') {
            $dosen = Dosen::where('user_id', $user->id)->first();
            $allowed = $dosen && $materi->mataKuliah->dosen_id === $dosen->id;
        } elseif ($user->role === 'mahasiswa') {
            $mhs = Mahasiswa::where('user_id', $user->id)->first();
            $allowed = $mhs && Krs::where('mahasiswa_id', $mhs->id)
                ->where('mata_kuliah_id', $materi->mata_kuliah_id)->exists();
        }

        if (!$allowed || !Storage::disk('local')->exists($materi->file_path)) {
            abort(403, 'Anda tidak berhak mengunduh materi ini.');
        }

        AuditHelper::log('MATERI_DOWNLOAD', 'ELEARNING', 'Materi ID ' . $materiId);
        return Storage::disk('local')->download($materi->file_path, $materi->judul . '.pdf');
    }

    public function dosenMateri()
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();
        $mk = $dosen ? \App\Models\MataKuliah::where('dosen_id', $dosen->id)->get() : collect();
        $materis = Materi::with('mataKuliah')->latest()->get();
        $tugass = Tugas::with(['mataKuliah', 'pengumpulan.mahasiswa.user'])->latest()->get();
        $krsList = $dosen
            ? Krs::with(['mahasiswa.user', 'mataKuliah', 'presensi'])
                ->whereHas('mataKuliah', fn($q) => $q->where('dosen_id', $dosen->id))
                ->get()
            : collect();

        return view('elearning.dosen', compact('mk', 'materis', 'tugass', 'krsList'));
    }

    public function uploadMateri(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,ppt,pptx,doc,docx|max:5120',
        ]);

        $file = $request->file('file');
        $path = $file->storeAs(
            'private_materis',
            time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName())
        );
        $hash = hash_file('sha256', $file->getRealPath());

        Materi::create([
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $path,
            'file_hash' => $hash,
        ]);

        AuditHelper::log('MATERI_UPLOAD', 'ELEARNING', 'Upload materi: ' . $request->judul);
        return back()->with('success', 'Materi berhasil diupload secara aman.');
    }

    public function storeTugas(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'judul' => 'required|string|max:200',
            'instruksi' => 'required|string',
            'deadline' => 'required|date',
        ]);

        Tugas::create($request->only('mata_kuliah_id','judul','instruksi','deadline'));
        AuditHelper::log('TUGAS_BUAT', 'ELEARNING', 'Buat tugas: ' . $request->judul);
        return back()->with('success', 'Tugas berhasil dibuat.');
    }

    public function kumpul(Request $request, $tugasId)
    {
        $mhs = Mahasiswa::where('user_id', Auth::id())->first();
        if (!$mhs) abort(403);

        $request->validate([
            'file' => 'required|file|mimes:pdf,zip,doc,docx|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('private_tugas');

        PengumpulanTugas::updateOrCreate(
            ['tugas_id' => $tugasId, 'mahasiswa_id' => $mhs->id],
            [
                'file_path' => $path,
                'file_hash' => hash_file('sha256', $file->getRealPath()),
            ]
        );

        AuditHelper::log('TUGAS_KUMPUL', 'ELEARNING', 'Tugas ID ' . $tugasId);
        return back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function nilaiPengumpulan(Request $request, $pengumpulanId)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $p = PengumpulanTugas::findOrFail($pengumpulanId);
        $p->update(['nilai' => $request->nilai, 'feedback' => $request->feedback]);

        AuditHelper::log('TUGAS_NILAI', 'ELEARNING', 'Pengumpulan ID ' . $pengumpulanId . ' Nilai ' . $request->nilai);
        return back()->with('success', 'Nilai & feedback tugas berhasil disimpan.');
    }

    public function simpanPresensi(Request $request, $krsId)
    {
        $request->validate([
            'pertemuan_ke' => 'required|integer|min:1|max:32',
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Presensi::updateOrCreate(
            ['krs_id' => $krsId, 'pertemuan_ke' => $request->pertemuan_ke],
            [
                'tanggal' => now()->toDateString(),
                'status' => $request->status,
                'keterangan' => $request->keterangan,
            ]
        );

        AuditHelper::log('PRESENSI_SIMPAN', 'ELEARNING', 'KRS ID ' . $krsId . ' pertemuan ' . $request->pertemuan_ke);
        return back()->with('success', 'Presensi berhasil disimpan.');
    }
}