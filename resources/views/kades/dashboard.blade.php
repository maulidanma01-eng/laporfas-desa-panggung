@extends('layouts.app')

@section('title', 'Dashboard Kepala Desa')

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Dashboard Kepala Desa Panggung</h1>
                <p style="margin: 0; color: #475569; font-size: 0.925rem;">
                    Ringkasan laporan terverifikasi dan status penanganan fasilitas desa.
                </p>
            </div>
            <a href="{{ route('kades.penanganan.index') }}" class="btn btn-primary">Persetujuan &amp; Penanganan</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.25rem;">
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Siap Ditangani (Terverifikasi)</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #b45309;">{{ $terverifikasiCount }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Proses Penanganan</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0369a1;">{{ $diprosesCount }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Selesai Ditangani</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #15803d;">{{ $selesaiCount }}</div>
        </div>
    </div>

    <div class="card">
        <h2>Antrean Penanganan Terbaru</h2>
        <table>
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Wilayah</th>
                    <th>Jenis Fasilitas</th>
                    <th>Keparahan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($antreanTerbaru as $item)
                    <tr>
                        <td><code>{{ $item->kode_tiket }}</code></td>
                        <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                        <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->keparahanLabel() }}</td>
                        <td><span class="role-badge">{{ $item->statusLabel() }}</span></td>
                        <td><a href="{{ route('kades.penanganan.show', $item) }}" class="btn btn-primary btn-sm">Tindak Lanjuti</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada laporan terverifikasi atau sedang diproses.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
