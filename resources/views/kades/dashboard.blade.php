@extends('layouts.app')

@section('title', 'Dashboard Kepala Desa')
@section('breadcrumb', 'KADES / DASHBOARD')

@section('header_actions')
    <a href="{{ route('kades.penanganan.index') }}" class="btn btn-primary btn-sm">Persetujuan &amp; Penanganan</a>
    <a href="{{ route('laporan.index') }}" class="btn btn-forest btn-sm">Ekspor Laporan</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot gold"></span> Siap Ditangani: {{ $terverifikasiCount }}</span>
        <span class="pill"><span class="pill-dot"></span> Proses Penanganan: {{ $diprosesCount }}</span>
        <span class="pill"><span class="pill-dot emerald"></span> Selesai Ditangani: {{ $selesaiCount }}</span>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Antrean Penanganan Terbaru</h2>
            <a href="{{ route('kades.monitoring.index') }}" class="btn btn-secondary btn-sm">Monitoring Semua</a>
        </div>
        <div class="table-wrap">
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
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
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
    </div>
@endsection
