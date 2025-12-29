<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    // --- 1. HALAMAN BERANDA (Dengan Search & Filter) ---
    public function index(Request $request)
    {
        // Cek Role: Jika Admin, lempar ke Dashboard Admin
        if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $query = Complaint::query();

        // Logika Search (Pencarian)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        // Logika Filter Kategori
        if ($request->has('kategori') && $request->kategori != 'Semua') {
            $query->where('kategori', 'like', '%' . $request->kategori . '%');
        }

        $complaints = $query->latest()->get();

        return view('home', compact('complaints'));
    }

    // --- 2. HALAMAN BUAT PENGADUAN (Form) ---
    public function create()
    {
        return view('create'); // Pastikan ada file resources/views/create.blade.php
    }

    // --- 3. PROSES SIMPAN PENGADUAN ---
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'kategori' => 'required',
            'judul' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'image' => 'image|file|max:2048'
        ]);

        // 2. Simpan Gambar jika ada
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('complaints', 'public');
        }

        // 3. Simpan ke Database
        Complaint::create([
            // --- TAMBAHKAN BARIS INI ---
            'user_id' => Auth::id(),    // <--- INI KUNCI PERBAIKANNYA
            // ---------------------------

            'nama' => Auth::user()->name,
            'jurusan' => Auth::user()->jurusan,
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'image' => $imagePath,
            'is_anonim' => $request->has('anonim'),
            'status' => 'Diajukan'
        ]);

        return redirect()->route('home')->with('success', 'Laporan berhasil dikirim!');
    }

    // --- 4. HALAMAN DETAIL PENGADUAN ---
    public function show($id)
    {
        $complaint = Complaint::findOrFail($id);
        return view('detail', compact('complaint'));
    }

    // --- 5. HALAMAN PELACAKAN (Tracking) ---
    public function track()
    {
        // Hanya tampilkan laporan milik user yang sedang login
        $complaints = Complaint::where('user_id', Auth::id())->latest()->get();
        return view('track', compact('complaints'));
    }

    // --- 6. HAPUS PENGADUAN ---
    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);

        // Hapus gambar dari penyimpanan jika ada
        if ($complaint->image && Storage::exists('public/' . $complaint->image)) {
            Storage::delete('public/' . $complaint->image);
        }

        $complaint->delete();
        return back()->with('success', 'Laporan dihapus.');
    }

    // --- 7. HALAMAN PROFIL SAYA ---
    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    // --- 8. HALAMAN EDIT PROFIL ---
    public function editProfile()
    {
        return view('edit-profile');
    }

    // --- 9. PROSES UPDATE PROFIL (Foto & Password) ---
   public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi
        $request->validate([
            'password' => 'nullable|min:6|confirmed',
            'photo' => 'nullable|image|max:2048',
        ]);

        // Siapkan pesan default
        $message = 'Profil berhasil diperbarui!';

        // 2. Update Password (Jika diisi)
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $message = 'Password berhasil diganti!';
        }

        // 3. Update Foto (Jika ada upload baru)
        if ($request->hasFile('photo')) {
            // Hapus foto lama agar server tidak penuh
            if ($user->profile_photo && Storage::exists('public/' . $user->profile_photo)) {
                Storage::delete('public/' . $user->profile_photo);
            }

            // Simpan foto baru
            $path = $request->file('photo')->store('profiles', 'public');
            $user->profile_photo = $path;

            // Ubah pesan notifikasi KHUSUS untuk foto
            $message = 'Foto profil berhasil diubah!';
        }

        // Jika mengubah keduanya sekaligus (Foto & Password)
        if ($request->filled('password') && $request->hasFile('photo')) {
            $message = 'Foto profil dan Password berhasil diperbarui!';
        }

        // Simpan perubahan ke database
        /** @var \App\Models\User $user */
        $user->save();

        return redirect()->route('profile')->with('success', $message);
    }
}
