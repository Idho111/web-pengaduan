@extends('layouts.app')

@section('content')
    <div class="page form-layout">
        <div class="header">
            <h2 onclick="history.back()" style="cursor:pointer;">
                <i class="fas fa-arrow-left"></i> Edit Profil
            </h2>
        </div>

        @if ($errors->any())
            <div style="background: #ae2012; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div style="text-align: center; margin-bottom: 25px;">

                <div
                    style="width: 130px; height: 130px; background: #2a2a3d; border-radius: 50%; margin: 0 auto 15px; overflow: hidden; border: 3px solid var(--primary-color); position: relative;">

                    @if (Auth::user()->profile_photo)
                        <img id="profile-preview" src="{{ asset('storage/' . Auth::user()->profile_photo) }}"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <img id="profile-preview"
                            src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    @endif
                </div>

                <p id="preview-text" style="color: #00ff88; font-size: 0.85rem; display: none; margin-bottom: 10px;">
                    <i class="fas fa-check"></i> Foto baru terpilih!
                </p>

                <label for="photo-input"
                    style="background: #2d2d44; color: white; padding: 8px 15px; border-radius: 20px; font-size: 0.85rem; cursor: pointer; border: 1px solid #3f3f5f; display: inline-block; transition: 0.2s;">
                    <i class="fas fa-camera"></i> Ganti Foto
                </label>

                <input type="file" name="photo" id="photo-input" style="display: none;" accept="image/*"
                    onchange="previewImage()">

            </div>

            <h3 style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 10px;">INFO AKUN
            </h3>

            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" value="{{ Auth::user()->name }}" class="input-readonly" readonly>
            </div>

            <div class="input-group">
                <label>NIM</label>
                <input type="text" value="{{ Auth::user()->nim }}" class="input-readonly" readonly>
            </div>

            <div class="input-group">
                <label>Jurusan</label>
                <input type="text" value="{{ Auth::user()->jurusan }}" class="input-readonly" readonly>
            </div>

            <h3
                style="color: var(--text-muted); font-size: 0.9rem; margin-top: 30px; margin-bottom: 10px; border-top: 1px solid #333; padding-top: 15px;">
                KEAMANAN (OPSIONAL)</h3>

            <div class="input-group">
                <label>Password Baru</label>
                <input type="password" name="password" placeholder="Isi hanya jika ingin mengganti password">
            </div>

            <div class="input-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password baru">
            </div>

            <button type="submit" class="btn-primary" style="margin-top: 25px;">Simpan Perubahan</button>
        </form>
    </div>
    <script>
        function previewImage() {
            const input = document.getElementById('photo-input');
            const preview = document.getElementById('profile-preview');
            const notifText = document.getElementById('preview-text');

            // Cek apakah user benar-benar memilih file
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    // 1. Ganti sumber gambar (src) dengan file yang baru dipilih
                    preview.src = e.target.result;

                    // 2. Munculkan teks notifikasi hijau
                    notifText.style.display = 'block';
                    notifText.innerHTML = '<i class="fas fa-check-circle"></i> Foto baru siap disimpan!';
                }

                // Baca file sebagai URL data
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
