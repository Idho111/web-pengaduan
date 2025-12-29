@extends('layouts.app')

@section('content')
    <div class="auth-container">
        <div class="auth-box">
            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="color:white; margin-bottom:5px;">Welcome Back!</h1>
                <p style="color:var(--text-muted);">Silahkan login untuk melapor</p>
            </div>

            @if (session('success'))
                <div
                    style="background: #2a9d8f; color: white; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;">
                    {{ session('success') }}
                </div>
            @endif

            @error('login_id')
                <div
                    style="background: #ae2012; color: white; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;">
                    {{ $message }}
                </div>
            @enderror

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="input-group">
                    <label>NIM / Nama</label>
                    <input type="text" name="login_id" placeholder="Masukkan NIM atau Nama Anda" required>
                </div>

                <div class="input-group" style="margin-top: 15px;">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan Password" required>
                </div>

                <div style="margin-top: 15px; display: flex; align-items: center;">
                    <label
                        style="color: var(--text-muted); display: flex; align-items: center; cursor: pointer; font-size: 0.9rem;">
                        <input type="checkbox" name="remember"
                            style="width: auto; margin-right: 8px; transform: scale(1.2);">
                        Ingat Saya
                    </label>
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 20px;">Login</button>

                <p style="text-align:center; margin-top:20px; color:#aaa; font-size:0.9rem;">
                    Belum punya akun? <a href="{{ route('register') }}" style="color:var(--accent);">Daftar disini</a>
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
