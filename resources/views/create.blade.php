@extends('layouts.app')

@section('content')
    <div class="page form-layout">
        <div class="header">
            <h2 onclick="history.back()" style="cursor:pointer;"><i class="fas fa-arrow-left"></i> Buat Pengaduan</h2>
        </div>

        <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <h3 style="color: var(--accent); font-size: 1rem; margin-bottom: 15px;">Data Pelapor</h3>

            <div id="data-diri-container">
                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" value="{{ Auth::user()->name }}" class="input-readonly" readonly>
                </div>
                <div class="input-group">
                    <label>Jurusan</label>
                    <input type="text" value="{{ Auth::user()->jurusan }}" class="input-readonly" readonly>
                </div>
                <div class="input-group">
                    <label>NIM</label>
                    <input type="text" value="{{ Auth::user()->nim }}" class="input-readonly" readonly>
                </div>
            </div>

            <div
                style="margin-top: 15px; margin-bottom: 20px; background: #2a2a3d; padding: 10px; border-radius: 8px; border: 1px solid #3f3f5f;">
                <label style="color:white; display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" id="anonim-check" name="anonim" value="1"
                        style="width: auto; margin-right: 10px;">
                    <span style="font-weight: bold;">Kirim sebagai Anonim</span>
                </label>
                <p style="font-size: 0.8rem; color: #a0a0b0; margin-top: 5px; margin-left: 24px;">
                    Nama Anda akan disembunyikan dari publik.
                </p>
            </div>

            <hr style="border: 0; border-top: 1px solid #333; margin: 20px 0;">

            <h3 style="color: var(--accent); font-size: 1rem; margin-bottom: 15px;">Detail Pengaduan</h3>

            <div class="input-group">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="Fasilitas Kampus">Fasilitas Kampus</option>
                    <option value="Pelayanan Akademik">Pelayanan Akademik</option>
                </select>
            </div>

            <div class="input-group">
                <label>Lokasi / Unit Terkait</label>
                <input type="text" name="lokasi" required placeholder="Contoh: Lab Komputer 1">
            </div>

            <div class="input-group">
                <label>Judul Pengaduan</label>
                <input type="text" name="judul" required placeholder="Ringkasan masalah">
            </div>

            <div class="input-group">
                <label>Bukti Foto (Opsional)</label>
                <input type="file" name="image" accept="image/*"
                    style="padding: 10px; background: #2a2a3d; border: 1px solid #3f3f5f; border-radius: 8px; width: 100%; color: #fff;">
            </div>

            <div class="input-group">
                <label>Deskripsi Masalah</label>
                <textarea name="deskripsi" rows="4" required placeholder="Jelaskan detail masalahnya..."></textarea>
            </div>

            <button type="submit" class="btn-primary">Kirim Laporan</button>
        </form>
    </div>

    <script>
        const anonimCheck = document.getElementById('anonim-check');
        const container = document.getElementById('data-diri-container');
        anonimCheck.addEventListener('change', function() {
            if (this.checked) container.style.opacity = '0.5';
            else container.style.opacity = '1';
        });
    </script>
@endsection
