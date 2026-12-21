<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Mahasiswa;
use App\Helpers\AuditHelper;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mahasiswa = $user->role === 'mahasiswa' ? Mahasiswa::where('user_id', $user->id)->first() : null;
        return view('profile.index', compact('user', 'mahasiswa'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nik' => 'nullable|string|max:20',
            'kelas' => 'nullable|string|max:20',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_profile'] = $request->file('photo')->store('profile_photos', 'public');
        }
        unset($data['photo']);
        $user->update($data);

        if ($user->role === 'mahasiswa') {
            $mhs = Mahasiswa::where('user_id', $user->id)->first();
            if ($mhs) {
                $mhs->update([
                    'nik' => $request->filled('nik') ? $request->nik : $mhs->nik,
                    'kelas' => $request->filled('kelas') ? $request->kelas : $mhs->kelas,
                ]);
            }
        }

        AuditHelper::log('PROFILE_UPDATE', 'PROFIL', 'Update profil');
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama salah.');
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
            'force_change_password' => 0, // Reset kewajiban ganti password
        ]);

        AuditHelper::log('PASSWORD_UPDATE', 'PROFIL', 'Ganti password');
        return back()->with('success', 'Password berhasil diubah.');
    }
}