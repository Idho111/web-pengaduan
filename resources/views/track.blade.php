@extends('layouts.app')

@section('content')
    <div class="page grid-layout">

        <div class="header">
            <div style="flex-grow: 1;">
                <h2 style="margin:0;">Laporan Saya</h2>
                <p style="margin:0; font-size:0.9rem; color:var(--text-muted);">Pantau status pengaduan Anda</p>
            </div>
        </div>

        @if ($complaints->isEmpty())
            <div style="grid-column: 1 / -1; width: 100%; text-align: center; margin-top: 50px; color: var(--text-muted);">
                <i class="fas fa-folder-open" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                <p>Anda belum pernah membuat laporan.</p>
                <a href="{{ route('create') }}" class="btn-primary"
                    style="display: inline-block; width: auto; padding: 10px 20px; text-decoration: none;">
                    Buat Laporan Baru
                </a>
            </div>
        @else
            @foreach ($complaints as $item)
                @php
                    // Tentukan Warna Badge Berdasarkan Status
                    $badgeClass = match ($item->status) {
                        'Diajukan' => 'status-new',
                        'Approved' => 'status-approved',
                        'Ditindaklanjuti' => 'status-process',
                        'Selesai' => 'status-done',
                        default => 'status-new',
                    };
                @endphp

                <a href="{{ route('detail', $item->id) }}" style="display: block; text-decoration: none; color: inherit;">
                    <div class="card">
                        <div class="card-header">
                            <span><i class="fas fa-clock"></i> {{ $item->created_at->diffForHumans() }}</span>
                            <span class="status-badge {{ $badgeClass }}">{{ $item->status }}</span>
                        </div>

                        <div class="card-title">{{ $item->judul }}</div>
                        <div class="card-desc">{{ Str::limit($item->deskripsi, 80) }}</div>

                        <div class="card-footer">
                            <span style="color: var(--accent); font-size: 0.85rem;">
                                <i class="fas fa-map-marker-alt"></i> {{ $item->lokasi }}
                            </span>
                            <span style="margin-left: auto; color: var(--text-muted); font-size: 0.8rem;">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        @endif

        <div style="height: 60px;"></div>
    </div>
@endsection
