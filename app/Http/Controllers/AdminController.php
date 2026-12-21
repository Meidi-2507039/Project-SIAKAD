<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PembayaranUkt;
use App\Models\PengaturanSistem;
use App\Models\User;
use App\Helpers\AuditHelper;

class AdminController extends Controller
{
    public function auditLog()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        return view('admin.log', compact('logs'));
    }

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
        return back()->with('success', 'UKT diverifikasi lunas.');
    }

    public function toggleNilai()
    {
        $current = PengaturanSistem::where('key_name', 'buka_nilai')->value('value');
        PengaturanSistem::updateOrCreate(
            ['key_name' => 'buka_nilai'],
            ['value' => $current == '1' ? '0' : '1']
        );

        AuditHelper::log('TOGGLE_NILAI', 'AKADEMIK', 'Status menjadi ' . ($current == '1' ? 'TUTUP' : 'BUKA'));
        return back()->with('success', 'Status jadwal nilai diubah.');
    }

    public function usersIndex()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function toggleUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->role === 'super_admin') abort(403);

        $user->update(['is_active' => !$user->is_active]);
        AuditHelper::log('USER_TOGGLE', 'SUPERADMIN', 'Toggle user ' . $user->username);
        return back()->with('success', 'Status akun diperbarui.');
    }
}