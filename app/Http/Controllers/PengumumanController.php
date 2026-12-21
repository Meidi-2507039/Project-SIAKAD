<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengumuman;
use App\Models\MataKuliah;
use App\Helpers\AuditHelper;

class PengumumanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Pengumuman::with(['user', 'mataKuliah'])->latest();

        if ($user->role === 'mahasiswa') {
            $query->whereIn('target_role', ['all', 'mahasiswa']);
        } elseif ($user->role === 'dosen') {
            $query->whereIn('target_role', ['all', 'dosen']);
        }

        $pengumuman = $query->get();
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();

        return view('pengumuman.index', compact('pengumuman', 'mataKuliah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string',
            'target_role' => 'required|in:all,mahasiswa,dosen',
            'mata_kuliah_id' => 'nullable|exists:mata_kuliah,id',
        ]);

        Pengumuman::create([
            'user_id' => Auth::id(),
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'target_role' => $request->target_role,
        ]);

        AuditHelper::log('PENGUMUMAN_BUAT', 'PENGUMUMAN', $request->judul);
        return back()->with('success', 'Pengumuman berhasil dipublikasikan.');
    }
}