@extends('layouts.app')

@section('content')
    <div class="page form-layout">
        <div class="header">
            <h2 onclick="history.back()" style="cursor:pointer;"><i class="fas fa-arrow-left"></i> Profil Saya</h2>
        </div>

        <div
            style="background: #1e1e2f; padding: 30px 20px; border-radius: 16px; text-align: center; margin-bottom: 30px; border: 1px solid #2d2d44;">

            <div
                style="width: 130px; height: 130px; background: #2a2a3d; border-radius: 50%; margin: 0 auto 15px; overflow: hidden; border: 4px solid var(--primary-color); display: flex; justify-content: center; align-items: center;">
                @if ($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Foto Profil"
                        style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <span style="font-size: 4rem; color: #fff; font-weight: bold;">{{ substr($user->name, 0, 1) }}</span>
                @endif
            </div>

            <h3 style="margin: 0; color: white; font-size: 1.2rem;">{{ $user->name }}</h3>
            <p style="color: var(--accent); margin: 5px 0;">{{ $user->jurusan }}</p>
            <p style="color: var(--text-muted); font-size: 0.9rem;">NIM: {{ $user->nim }}</p>
        </div>

        @if (session('success'))
            <div id="success-alert"
                style="
            background: #2a9d8f;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #218c7d;
            transition: opacity 1s ease-out; /* Efek memudar selama 1 detik */
            opacity: 1; /* Awalnya terlihat jelas */
        ">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div style="margin-bottom: 30px;">
            <h4 style="color: var(--text-muted); margin-bottom: 15px; font-size: 0.9rem;">PENGATURAN</h4>

            <a href="{{ route('profile.edit') }}" style="text-decoration: none; color: inherit;">
                <div class="menu-item">
                    <i class="fas fa-user-cog"></i>
                    <span>Edit Profil</span>
                    <span style="font-size: 0.7rem; color: #666; margin-left: auto;"></span>
                </div>
            </a>

            <div class="menu-item" onclick="alert('Fitur notifikasi akan segera hadir!')">
                <i class="fas fa-bell"></i> Notifikasi
            </div>

            <div class="menu-item" onclick="alert('Aplikasi Pengaduan v1.0')">
                <i class="fas fa-info-circle"></i> Tentang Aplikasi
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Keluar Akun</button>
        </form>
    </div>

    <style>
        .menu-item {
            background: #2a2a3d;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: 0.2s;
            border: 1px solid #3f3f5f;
        }

        .menu-item:hover {
            background: #3f3f5f;
            transform: translateX(5px);
        }

        .menu-item i {
            width: 20px;
            text-align: center;
            color: var(--accent);
        }

        .btn-logout {
            width: 100%;
            padding: 15px;
            background: #3d1a1a;
            color: #ff4d4d;
            border: 1px solid #5a2a2a;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 1rem;
            transition: 0.2s;
        }

        .btn-logout:active {
            transform: scale(0.98);
        }
    </style>
    <script>
        // Tunggu dokumen selesai dimuat
        document.addEventListener("DOMContentLoaded", function() {
            const alertBox = document.getElementById('success-alert');

            // Jika notifikasi ada
            if (alertBox) {
                // 1. Tunggu 3 detik (3000ms) sebelum mulai menghilang
                setTimeout(() => {

                    // 2. Ubah opacity jadi 0 (Mulai memudar)
                    alertBox.style.opacity = '0';

                    // 3. Setelah transisi selesai (1 detik sesuai CSS), hilangkan elemen dari layout
                    setTimeout(() => {
                        alertBox.style.display = 'none';
                    }, 1000); // Waktu ini harus sama dengan durasi transition CSS (1s)

                }, 3000);
            }
        });
    </script>
@endsection
