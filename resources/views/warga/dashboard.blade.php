@extends('layouts.app')

@section('title', 'Beranda Warga')

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Selamat Datang, {{ $user->name }}</h1>
                <p style="margin: 0; color: #475569; font-size: 0.925rem;">
                    Pantau dan laporkan kerusakan fasilitas umum di Desa Panggung
                    @if ($user->rt)
                        (Wilayah: <strong>{{ $user->rt->dusun->nama_dusun ?? '-' }} / RT {{ $user->rt->nomor_rt }}</strong>)
                    @endif
                </p>
            </div>
            <a href="{{ route('warga.pengaduan.create') }}" class="btn btn-primary">+ Buat Pengaduan Baru</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem; margin-bottom: 1.25rem;">
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Total Laporan</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ $summary['total'] }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Menunggu / Verifikasi</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #b45309;">{{ $summary['menunggu'] }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Proses Penanganan</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0369a1;">{{ $summary['diproses'] }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Selesai Ditangani</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #15803d;">{{ $summary['selesai'] }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Ditolak</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #b91c1c;">{{ $summary['ditolak'] }}</div>
        </div>
    </div>

    <div class="card">
        <div class="flex-between">
            <h2 style="margin: 0;">Laporan Terbaru Saya</h2>
            <a href="{{ route('warga.pengaduan.index') }}" class="btn btn-secondary btn-sm">Lihat Semua Status</a>
        </div>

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
                        <td>{{ $item->keparahanLabel() }}</td>
                        <td><span class="role-badge">{{ $item->statusLabel() }}</span></td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('warga.pengaduan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Anda belum memiliki pengaduan. Klik "Buat Pengaduan Baru" untuk melapor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
