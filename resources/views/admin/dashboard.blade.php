@extends('layouts.app')

@section('content')
    <div class="page" style="max-width: 1200px; margin: 0 auto; padding-top: 40px;">

        <div class="header">
            <h2>Dashboard Admin</h2>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    style="background: #ae2012; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Logout</button>
            </form>
        </div>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <div class="card" style="text-align: center;">
                <h3>{{ $complaints->count() }}</h3>
                <p style="color: #aaa;">Total Laporan</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="color: #ae2012;">{{ $complaints->where('status', 'Diajukan')->count() }}</h3>
                <p style="color: #aaa;">Perlu Dicek</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3 style="color: #2a9d8f;">{{ $complaints->where('status', 'Selesai')->count() }}</h3>
                <p style="color: #aaa;">Selesai</p>
            </div>
        </div>

        <div style="overflow-x: auto; background: #1e1e2f; padding: 20px; border-radius: 12px; border: 1px solid #2d2d44;">
            <table style="width: 100%; border-collapse: collapse; color: white; min-width: 800px;">
                <thead>
                    <tr style="border-bottom: 2px solid #333; text-align: left;">
                        <th style="padding: 15px;">Tgl</th>
                        <th style="padding: 15px;">Pelapor</th>
                        <th style="padding: 15px;">Judul</th>
                        <th style="padding: 15px;">Status</th>
                        <th style="padding: 15px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($complaints as $item)
                        <tr style="border-bottom: 1px solid #2d2d44;">
                            <td style="padding: 15px; color: #aaa;">{{ $item->created_at->format('d/m/y') }}</td>
                            <td style="padding: 15px;">
                                {{ $item->is_anonim ? 'Anonim' : $item->nama }}<br>
                                <span style="font-size: 0.8rem; color: #aaa;">{{ $item->jurusan }}</span>
                            </td>
                            <td style="padding: 15px;">
                                {{ $item->judul }}
                                <a href="{{ route('detail', $item->id) }}"
                                    style="font-size: 0.8rem; color: var(--accent); margin-left: 5px;">[Lihat Detail]</a>
                            </td>
                            <td style="padding: 15px;">
                                <form action="{{ route('admin.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                        style="padding: 5px; background: #0f0f1a; color: white; border: 1px solid #333; border-radius: 4px;">
                                        <option value="Diajukan" {{ $item->status == 'Diajukan' ? 'selected' : '' }}>
                                            Diajukan</option>
                                        <option value="Approved" {{ $item->status == 'Approved' ? 'selected' : '' }}>
                                            Approved</option>
                                        <option value="Ditindaklanjuti"
                                            {{ $item->status == 'Ditindaklanjuti' ? 'selected' : '' }}>Proses</option>
                                        <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai
                                        </option>
                                    </select>
                                </form>
                            </td>
                            <td style="padding: 15px;">
                                <form action="{{ route('destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="background: none; border: none; color: #ae2012; cursor: pointer;"><i
                                            class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
