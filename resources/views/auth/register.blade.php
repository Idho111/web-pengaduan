@extends('layouts.app')

@section('content')
    <div class="auth-container">
        <div class="auth-box">
            <div style="text-align: center; margin-bottom: 20px;">
                <h1 style="color:white; margin-bottom:5px;">Daftar Akun</h1>
                <p style="color:var(--text-muted);">Buat akun untuk mulai melapor</p>
            </div>

            <form action="{{ route('register.process') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama Anda">
                </div>

                <div class="input-group">
                    <label>NIM</label>
                    <input type="text" name="nim" required placeholder="Nomor Induk Mahasiswa">
                </div>

                <div class="input-group">
                    <label>Jurusan</label>
                    <select name="jurusan" required>
                        <option value="Informatika">Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Buat Password">
                </div>

                <button type="submit" class="btn-primary">Daftar Sekarang</button>

                <p style="text-align:center; margin-top:20px; color:#aaa; font-size:0.9rem;">
                    Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--accent);">Login disini</a>
                </p>
            </form>
        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            .auth-container {
                display: block;
                padding: 30px 20px;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .auth-box {
                width: 100%;
                background: transparent;
                padding: 0;
                border: none;
                box-shadow: none;
            }
        }
    </style>
@endsection
