<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PembayaranUkt;
use App\Models\PengaturanSistem;
use App\Models\User;
use App\Models\PmbPendaftar;
use App\Helpers\AuditHelper;

class AdminController extends Controller
{
    /* ================= AUDIT TRAIL: HANYA SUPER ADMIN ================= */
    public function auditLog()
    {
        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Audit Trail hanya dapat diakses oleh Super Admin.');
        }

        $logs = ActivityLog::with('user')->latest()->paginate(20);
        return view('admin.log', compact('logs'));
    }

    /* ================= KEUANGAN: VERIFIKASI UKT ================= */
    public function uktIndex()
    {
        $ukts = PembayaranUkt::with('mahasiswa.user')->latest()->get();
        return view('admin.ukt', compact('ukts'));
    }

    public function verifikasiUkt($id)
    {
        $ukt = PembayaranUkt::findOrFail($id);

        $ukt->update([
            'status'        => 'lunas',
            'tanggal_bayar' => now(),
            'verified_by'   => auth()->id(),
        ]);

        AuditHelper::log('UKT_VERIFY', 'KEUANGAN', 'Verifikasi UKT ID ' . $id);
        return back()->with('success', 'UKT berhasil diverifikasi lunas.');
    }

    /* ================= AKADEMIK: TOGGLE JADWAL ================= */
    public function toggleNilai()
    {
        $current = PengaturanSistem::where('key_name', 'buka_nilai')->value('value');
        PengaturanSistem::updateOrCreate(
            ['key_name' => 'buka_nilai'],
            ['value' => $current == '1' ? '0' : '1']
        );

        AuditHelper::log('TOGGLE_NILAI', 'AKADEMIK', 'Status menjadi ' . ($current == '1' ? 'TUTUP' : 'BUKA'));
        return back()->with('success', 'Status jadwal input nilai diubah.');
    }

    public function toggleKrs()
    {
        $current = PengaturanSistem::where('key_name', 'buka_krs')->value('value');
        PengaturanSistem::updateOrCreate(
            ['key_name' => 'buka_krs'],
            ['value' => $current == '1' ? '0' : '1']
        );

        AuditHelper::log('TOGGLE_KRS', 'AKADEMIK', 'Status KRS menjadi ' . ($current == '1' ? 'TUTUP' : 'BUKA'));
        return back()->with('success', 'Status pengisian KRS diubah.');
    }

    /* ================= SUPER ADMIN: KELOLA USER ================= */
    public function usersIndex()
    {
        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Kelola Pengguna hanya untuk Super Admin.');
        }

        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function toggleUser($id)
    {
        if (auth()->user()->role !== 'super_admin') {
            abort(403);
        }

        $user = User::findOrFail($id);
        if ($user->role === 'super_admin') {
            abort(403, 'Akun Super Admin tidak dapat dinonaktifkan.');
        }

        $user->update(['is_active' => !$user->is_active]);
        AuditHelper::log('USER_TOGGLE', 'SUPERADMIN', 'Toggle user ' . $user->username);

        return back()->with('success', 'Status akun diperbarui.');
    }

    /* ================= PMB: DATA PENDAFTAR ================= */
    public function pmbIndex()
    {
        $pendaftar = PmbPendaftar::latest()->paginate(15);
        return view('admin.pmb', compact('pendaftar'));
    }

    public function pmbTerima($id)
    {
        $p = PmbPendaftar::findOrFail($id);
        $p->update(['status_seleksi' => 'lulus']);
        AuditHelper::log('PMB_TERIMA', 'PMB', 'Terima pendaftar ' . $p->no_pendaftaran);
        return back()->with('success', 'Pendaftar diterima.');
    }

    public function pmbTolak($id)
    {
        $p = PmbPendaftar::findOrFail($id);
        $p->update(['status_seleksi' => 'tidak_lulus']);
        AuditHelper::log('PMB_TOLAK', 'PMB', 'Tolak pendaftar ' . $p->no_pendaftaran);
        return back()->with('success', 'Pendaftar ditolak.');
    }
}