<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;
use App\Models\Dosen;
use App\Models\Jadwal;
use App\Helpers\AuditHelper;

class AkademikController extends Controller
{
    public function mataKuliahIndex()
    {
        $mk = MataKuliah::with(['dosen.user', 'jadwal'])->orderBy('kode_mk')->get();
        $dosen = Dosen::with('user')->get();

        return view('akademik.mata_kuliah', compact('mk', 'dosen'));
    }

    public function mataKuliahStore(Request $request)
    {
        $data = $request->validate([
            'kode_mk'     => 'required|string|max:20|unique:mata_kuliah,kode_mk',
            'nama_mk'     => 'required|string|max:150',
            'sks'         => 'required|integer|min:1|max:6',
            'semester'    => 'required|integer|min:1|max:8',
            'prodi'       => 'required|string|max:100',
            'jenis_kelas' => 'nullable|string|max:100',
            'dosen_id'    => 'nullable|exists:dosen,id',
        ]);

        MataKuliah::create($data);
        AuditHelper::log('MK_TAMBAH', 'AKADEMIK', 'MK ' . $data['kode_mk']);
        return back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function mataKuliahUpdate(Request $request, $id)
    {
        $mk = MataKuliah::findOrFail($id);

        $data = $request->validate([
            'kode_mk'     => 'required|string|max:20|unique:mata_kuliah,kode_mk,' . $mk->id,
            'nama_mk'     => 'required|string|max:150',
            'sks'         => 'required|integer|min:1|max:6',
            'semester'    => 'required|integer|min:1|max:8',
            'prodi'       => 'required|string|max:100',
            'jenis_kelas' => 'nullable|string|max:100',
            'dosen_id'    => 'nullable|exists:dosen,id',
        ]);

        $mk->update($data);
        AuditHelper::log('MK_UPDATE', 'AKADEMIK', 'MK ID ' . $mk->id);
        return back()->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function mataKuliahDestroy($id)
    {
        $mk = MataKuliah::findOrFail($id);
        if ($mk->krs()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus MK karena sudah ada KRS mahasiswa.');
        }
        $mk->delete();
        AuditHelper::log('MK_HAPUS', 'AKADEMIK', 'MK ID ' . $id);
        return back()->with('success', 'Mata kuliah berhasil dihapus.');
    }

    public function jadwalIndex()
    {
        $jadwal = Jadwal::with(['mataKuliah.dosen.user'])
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();
        $mk = MataKuliah::orderBy('nama_mk')->get();

        return view('akademik.jadwal', compact('jadwal', 'mk'));
    }

    public function jadwalStore(Request $request)
    {
        $data = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required',
            'ruang'          => 'required|string|max:50',
            'tahun_akademik' => 'required|string|max:20',
        ]);

        Jadwal::create($data);
        AuditHelper::log('JADWAL_TAMBAH', 'AKADEMIK', 'MK ID ' . $data['mata_kuliah_id']);
        return back()->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function jadwalDestroy($id)
    {
        $j = Jadwal::findOrFail($id);
        $j->delete();
        AuditHelper::log('JADWAL_HAPUS', 'AKADEMIK', 'Jadwal ID ' . $id);
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}