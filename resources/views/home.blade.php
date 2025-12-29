@extends('layouts.app')

@section('content')
    <div class="page grid-layout">

        <div class="header" style="align-items: center; gap: 15px;">

            <div class="greeting-box" style="flex-grow: 1;">
                <p style="margin:0; font-size:0.8rem; color:var(--text-muted);">
                    Halo, {{ Auth::user()->name }}!
                </p>
                <h2 style="margin:0;">Beranda</h2>
            </div>

            <div style="display: flex; gap: 10px; align-items: center; flex-grow: 1; justify-content: flex-end;">

                <form action="{{ route('home') }}" method="GET" style="position: relative; width: 100%; max-width: 200px;">
                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif

                    <input type="text" name="search" placeholder="Cari..." value="{{ request('search') }}"
                        style="width: 100%; padding: 10px 15px 10px 35px; background: #2a2a3d; border: 1px solid #3f3f5f; border-radius: 50px; color: white; outline: none; font-size: 0.9rem;">

                    <button type="submit"
                        style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #a0a0b0; cursor: pointer;">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <a href="{{ route('profile') }}" style="text-decoration: none; flex-shrink: 0;">
                    <div
                        style="width: 55px; height: 55px; background: linear-gradient(135deg, #6a0dad, #b15eff); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: white; border: 2px solid #1e1e2f; cursor: pointer; overflow: hidden; position: relative;">

                        @if (Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Profile"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <span style="font-weight: bold; font-size: 1.4rem;">
                                {{ substr(Auth::user()->name ?? 'M', 0, 1) }}
                            </span>
                        @endif

                    </div>
                </a>

            </div>
        </div>

        <style>
            @media (max-width: 400px) {
                .greeting-box {
                    display: none;
                }

                /* Sembunyikan sapaan di HP kecil agar search bar muat */
            }
        </style>
    </div>

    <div class="tabs">
        <a href="{{ route('home', ['kategori' => 'Semua']) }}"
            class="tab-btn {{ request('kategori') == 'Semua' || !request('kategori') ? 'active' : '' }}">Semua</a>
        <a href="{{ route('home', ['kategori' => 'Fasilitas']) }}"
            class="tab-btn {{ request('kategori') == 'Fasilitas' ? 'active' : '' }}">Fasilitas</a>
        <a href="{{ route('home', ['kategori' => 'Pelayanan']) }}"
            class="tab-btn {{ request('kategori') == 'Pelayanan' ? 'active' : '' }}">Layanan</a>
    </div>

    @foreach ($complaints as $item)
        @php
            $displayName = $item->is_anonim ? substr($item->nama, 0, 1) . '***' . substr($item->nama, -1) : $item->nama;
            $statusClass = match ($item->status) {
                'Diajukan' => 'status-new',
                'Approved' => 'status-approved',
                'Ditindaklanjuti' => 'status-process',
                default => 'status-done',
            };
        @endphp

        <a href="{{ route('detail', $item->id) }}" style="display: block; text-decoration: none; color: inherit;">
            <div class="card">
                <div class="card-header">
                    <span><i class="fas fa-tag"></i> {{ $item->kategori }}</span>
                    <span><i class="fas fa-map-marker-alt"></i> {{ $item->lokasi }}</span>
                </div>
                <div class="card-title">{{ $item->judul }}</div>

                <div class="card-desc">{{ Str::limit($item->deskripsi, 100) }}</div>
                @if ($item->image)
                    <div style="font-size: 0.8rem; color: var(--accent); margin-bottom: 10px;">
                        <i class="fas fa-camera"></i> Melampirkan Bukti Foto
                    </div>
                @endif

                <div class="card-footer">
                    <span><i class="fas fa-user"></i> {{ $displayName }}</span>
                    <span style="margin-left:auto;" class="status-badge {{ $statusClass }}">{{ $item->status }}</span>
                </div>
            </div>
        </a>
    @endforeach
    </div>
@endsection
