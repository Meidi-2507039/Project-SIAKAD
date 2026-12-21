<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Helpers\AuditHelper;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->login;

        $user = User::where('email', $login)
            ->orWhere('username', $login)
            ->orWhereHas('mahasiswa', fn($q) => $q->where('nim', $login))
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            AuditHelper::log('LOGIN_FAILED', 'AUTH', 'Gagal login: ' . $login);
            return back()->with('error', 'Email/Username/NIM atau password salah.')->onlyInput('login');
        }

        if (!$user->is_active) {
            return back()->with('error', 'Akun Anda dinonaktifkan.');
        }

        Auth::login($user);
        $request->session()->regenerate();
        $user->update([
            'active_session_id' => session()->getId(),
            'last_activity'     => now(),
        ]);

        AuditHelper::log('LOGIN_SUCCESS', 'AUTH', 'Login sebagai ' . $user->role);

        return redirect()->intended('/dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:150',
            'nim'      => 'required|string|max:20|unique:mahasiswa,nim|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'prodi'    => 'required|string',
            'kelas'    => 'required|string|max:20',
        ]);

        $jurusan = 'Teknik';
        if (str_contains($data['prodi'], 'Informatika') || str_contains($data['prodi'], 'Komputer') || str_contains($data['prodi'], 'Sistem Informasi') || str_contains($data['prodi'], 'Perangkat Lunak')) {
            $jurusan = 'Teknik Informatika';
        } elseif (str_contains($data['prodi'], 'Keperawatan') || str_contains($data['prodi'], 'Laboratorium') || str_contains($data['prodi'], 'Elektro-Medis')) {
            $jurusan = 'Kesehatan';
        }

        $user = User::create([
            'username' => $data['nim'],
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'mahasiswa',
            'is_active'=> true,
        ]);

        // NIK dummy UNIK (menghindari duplicate pada kolom nik unique)
        $nikDummy = 'NIK' . substr(md5($data['nim']), 0, 12);

        Mahasiswa::create([
            'user_id'  => $user->id,
            'nim'      => $data['nim'],
            'nik'      => $nikDummy,
            'prodi'    => $data['prodi'],
            'jurusan'  => $jurusan,
            'angkatan' => date('Y'),
            'kelas'    => $data['kelas'],
            'status_akademik' => 'aktif',
            'ipk'      => 0.00,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $user->update([
            'active_session_id' => session()->getId(),
            'last_activity'     => now(),
        ]);

        AuditHelper::log('REGISTER', 'AUTH', 'Registrasi mahasiswa: ' . $data['nim'] . ' - ' . $data['prodi']);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();
        AuditHelper::log('LOGOUT', 'AUTH', 'User logout');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        User::where('id', $userId)->update(['active_session_id' => null]);

        return redirect()->route('login');
    }
}