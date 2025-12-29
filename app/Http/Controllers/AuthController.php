<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan Form Login
    public function showLogin() {
        return view('auth.login');
    }

    // Tampilkan Form Register
    public function showRegister() {
        return view('auth.register');
    }

    // Proses Register (Daftar Akun Baru)
    public function processRegister(Request $request) {
        $request->validate([
            'name' => 'required',
            'nim' => 'required|unique:users',
            'jurusan' => 'required',
            'password' => 'required|min:4'
        ]);

        User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'password' => Hash::make($request->password) // Enkripsi password
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silahkan login.');
    }

    // Proses Login (Bisa pakai Nama atau NIM + Remember Me)
   public function processLogin(Request $request) {
        // 1. Validasi input
        $request->validate([
            'login_id' => 'required',
            'password' => 'required'
        ]);

        // 2. Cek tipe input (NIM = Angka, Nama/Username = Huruf)
        $fieldType = is_numeric($request->login_id) ? 'nim' : 'name';

        // 3. Siapkan kredensial
        $credentials = [
            $fieldType => $request->login_id,
            'password' => $request->password
        ];

        // 4. Ingat Saya
        $remember = $request->has('remember');

        // 5. Eksekusi Login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Cek Role User
            if (Auth::user()->role == 'admin') {
                // Jika Admin, lempar ke Dashboard Admin
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin!');
            }

            // Jika Mahasiswa, lempar ke Home
            return redirect()->route('home');
        }

        // Jika Gagal
        return back()->withErrors(['login_id' => 'Akun tidak ditemukan atau Password salah!']);
    }
    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
