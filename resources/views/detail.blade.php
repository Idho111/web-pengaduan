@extends('layouts.app')

@section('content')
    <div class="page form-layout">
        <div class="header">
            <h2 onclick="history.back()" style="cursor:pointer; margin: 0;">
                <i class="fas fa-arrow-left"></i> Detail
            </h2>
        </div>

        <div style="margin-top: 10px;">
            <div style="margin-bottom: 20px;">
                @php
                    $statusColor = match ($complaint->status) {
                        'Diajukan' => '#444',
                        'Approved' => '#005f73',
                        'Ditindaklanjuti' => '#ae2012',
                        'Selesai' => '#2a9d8f',
                        default => '#444',
                    };
                @endphp
                <span
                    style="background: {{ $statusColor }}; padding: 8px 16px; border-radius: 50px; color: white; font-weight: bold; font-size: 0.9rem; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
                    {{ $complaint->status }}
                </span>
            </div>

            <h1 style="font-size: 1.6rem; margin-bottom: 10px; line-height: 1.3;">{{ $complaint->judul }}</h1>

            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
                <span
                    style="background: #2a2a3d; color: var(--accent); padding: 5px 10px; border-radius: 8px; font-size: 0.8rem;">
                    <i class="fas fa-tag"></i> {{ $complaint->kategori }}
                </span>
                <span
                    style="background: #2a2a3d; color: #a0a0b0; padding: 5px 10px; border-radius: 8px; font-size: 0.8rem;">
                    <i class="fas fa-map-marker-alt"></i> {{ $complaint->lokasi }}
                </span>
            </div>

            <div
                style="background: #1e1e2f; padding: 20px; border-radius: 12px; border: 1px solid #2d2d44; line-height: 1.6; color: #e0e0e0; margin-bottom: 20px;">
                <h4 style="margin-top: 0; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 10px;">Deskripsi
                    Masalah:</h4>
                {{ $complaint->deskripsi }}
            </div>

            @if ($complaint->image)
                <div style="margin-bottom: 20px;">
                    <h4 style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 10px;">Bukti Foto (Klik untuk
                        memperbesar):</h4>
                    <div style="border-radius: 12px; overflow: hidden; border: 1px solid #3f3f5f;">
                        <img src="{{ asset('storage/' . $complaint->image) }}" alt="Bukti Pengaduan"
                            style="width: 100%; display: block; cursor: pointer;" onclick="openImageModal(this.src)">
                    </div>
                </div>
            @endif

            <div
                style="font-size: 0.85rem; color: #666; margin-bottom: 30px; border-top: 1px solid #333; padding-top: 15px;">
                <p style="margin: 5px 0;">
                    <i class="fas fa-user-circle"></i> Dilaporkan oleh:
                    <span style="color: #bbb; font-weight: bold;">
                        @if ($complaint->is_anonim)
                            Anonim (Disembunyikan)
                        @else
                            {{ $complaint->nama }} ({{ $complaint->jurusan }})
                        @endif
                    </span>
                </p>
                <p style="margin: 5px 0;">
                    <i class="far fa-clock"></i> Tanggal: {{ $complaint->created_at->format('d M Y, H:i') }} WIB
                </p>
            </div>

            <div style="background: #151525; padding: 20px; border-radius: 16px; border: 1px solid #333;">
                <h3 style="margin-top: 0; margin-bottom: 25px; border-bottom: 1px solid #333; padding-bottom: 10px;">
                    <i class="fas fa-history"></i> Jejak Laporan
                </h3>

                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-status" style="color: var(--accent);">Laporan Masuk</div>
                        <div class="timeline-date">Laporan telah diterima sistem</div>
                    </div>

                    @php $isApproved = in_array($complaint->status, ['Approved', 'Ditindaklanjuti', 'Selesai']); @endphp
                    <div class="timeline-item {{ $isApproved ? '' : 'inactive' }}">
                        <div class="timeline-status" style="{{ $isApproved ? 'color: var(--accent);' : 'color: #555;' }}">
                            Diverifikasi (Approved)</div>
                        <div class="timeline-date">Admin telah menyetujui laporan</div>
                    </div>

                    @php $isProses = in_array($complaint->status, ['Ditindaklanjuti', 'Selesai']); @endphp
                    <div class="timeline-item {{ $isProses ? '' : 'inactive' }}">
                        <div class="timeline-status" style="{{ $isProses ? 'color: var(--accent);' : 'color: #555;' }}">
                            Sedang Ditindaklanjuti</div>
                        <div class="timeline-date">Teknisi sedang memperbaiki</div>
                    </div>

                    @php $isSelesai = $complaint->status == 'Selesai'; @endphp
                    <div class="timeline-item {{ $isSelesai ? '' : 'inactive' }}">
                        <div class="timeline-status" style="{{ $isSelesai ? 'color: #2a9d8f;' : 'color: #555;' }}">Selesai
                        </div>
                        <div class="timeline-date">Laporan ditutup</div>
                    </div>
                </div>
            </div>
            <div style="height: 50px;"></div>
        </div>
    </div>

    <div id="imageModal" onclick="closeImageModal()"
        style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.9); justify-content: center; align-items: center;">
        <img id="modalImg" style="margin: auto; display: block; max-width: 90%; max-height: 90%; border-radius: 8px;">
    </div>
    <style>
        .timeline-item.inactive::before {
            background: #333 !important;
            border-color: #444 !important;
        }

        .timeline-item.inactive .timeline-status {
            font-weight: normal;
        }
    </style>
    <script>
        function openImageModal(src) {
            document.getElementById("imageModal").style.display = "flex";
            document.getElementById("modalImg").src = src;
        }

        function closeImageModal() {
            document.getElementById("imageModal").style.display = "none";
        }
    </script>
@endsection
