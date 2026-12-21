<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dosen;
use App\Models\Krs;
use App\Models\Nilai;
use App\Models\PengaturanSistem;
use App\Helpers\AuditHelper;

class NilaiController extends Controller
{
    public function dosenIndex()
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();

        $krs = $dosen
            ? Krs::with(['mahasiswa.user', 'mataKuliah'])
                ->whereHas('mataKuliah', fn($q) => $q->where('dosen_id', $dosen->id))
                ->get()
            : collect();

        $bukaNilai = PengaturanSistem::where('key_name', 'buka_nilai')->value('value') == '1';

        return view('nilai.dosen', compact('krs', 'bukaNilai'));
    }

    public function update(Request $request, $krsId)
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();
        $krs = Krs::with('mataKuliah')->findOrFail($krsId);

        if (!$dosen || (int)$krs->mataKuliah->dosen_id !== (int)$dosen->id) {
            abort(403, 'Anda bukan dosen pengampu mata kuliah ini.');
        }

        if (PengaturanSistem::where('key_name', 'buka_nilai')->value('value') !== '1') {
            AuditHelper::log('NILAI_BLOCKED_SCHEDULE', 'NILAI', 'Di luar jadwal');
            abort(403, 'Form input nilai sedang dikunci.');
        }

        $request->validate([
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts'   => 'required|numeric|min:0|max:100',
            'nilai_uas'   => 'required|numeric|min:0|max:100',
        ]);

        $akhir = ($request->nilai_tugas * 0.3) + ($request->nilai_uts * 0.3) + ($request->nilai_uas * 0.4);
        $grade = $akhir >= 85 ? 'A' : ($akhir >= 75 ? 'B+' : ($akhir >= 65 ? 'B' : 'C'));

        Nilai::updateOrCreate(
            ['krs_id' => $krsId],
            [
                'nilai_tugas' => $request->nilai_tugas,
                'nilai_uts'   => $request->nilai_uts,
                'nilai_uas'   => $request->nilai_uas,
                'nilai_akhir' => $akhir,
                'grade'       => $grade,
                'is_published'=> 1,
                'updated_by'  => Auth::id(),
            ]
        );

        AuditHelper::log('NILAI_UPDATE', 'NILAI', 'KRS ' . $krsId . ' -> ' . $grade);
        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    public function mahasiswaView()
    {
        $mhsId = Auth::user()->mahasiswa->id ?? 0;
        $nilais = Nilai::with('krs.mataKuliah')
            ->whereHas('krs', fn($q) => $q->where('mahasiswa_id', $mhsId))
            ->where('is_published', 1)
            ->get();

        return view('nilai.mahasiswa', compact('nilais'));
    }
}