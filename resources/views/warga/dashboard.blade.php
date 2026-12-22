@extends('layouts.app')

@section('title', 'Beranda Warga')
@section('breadcrumb', 'WARGA / BERANDA' . ($user->rt ? ' — RT ' . $user->rt->nomor_rt : ''))

@section('header_actions')
    <a href="{{ route('warga.pengaduan.create') }}" class="btn btn-primary btn-sm">+ Buat Pengaduan</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot"></span> Total Laporan: {{ $summary['total'] }}</span>
        <span class="pill"><span class="pill-dot gold"></span> Menunggu / Verifikasi: {{ $summary['menunggu'] }}</span>
        <span class="pill"><span class="pill-dot"></span> Proses Penanganan: {{ $summary['diproses'] }}</span>
        <span class="pill"><span class="pill-dot emerald"></span> Selesai: {{ $summary['selesai'] }}</span>
        <span class="pill"><span class="pill-dot danger"></span> Ditolak: {{ $summary['ditolak'] }}</span>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Laporan Terbaru Saya</h2>
            <a href="{{ route('warga.pengaduan.index') }}" class="btn btn-secondary btn-sm">Lihat Semua Status</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Jenis Fasilitas</th>
                        <th>Keparahan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentPengaduans as $item)
                        <tr>
                            <td><code>{{ $item->kode_tiket }}</code></td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td class="tabular">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('warga.pengaduan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Anda belum memiliki pengaduan. Klik "+ Buat Pengaduan" untuk melapor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
