@extends('layouts.app')

@section('title', 'Dashboard Ketua RT')

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Dashboard Ketua RT</h1>
                <p style="margin: 0; color: #475569; font-size: 0.925rem;">
                    Wilayah: <strong>{{ $user->rt->dusun->nama_dusun ?? '-' }} / RT {{ $user->rt->nomor_rt ?? '-' }}</strong>
                </p>
            </div>
            <a href="{{ route('rt.verifikasi.index') }}" class="btn btn-primary">Buka Verifikasi Masuk</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.25rem;">
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Menunggu Verifikasi RT</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #b45309;">{{ $antreanCount }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Diteruskan ke Kadus</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f766e;">{{ $diteruskanCount }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Ditolak</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #b91c1c;">{{ $ditolakCount }}</div>
        </div>
    </div>

    <div class="card">
        <h2>Antrean Verifikasi Masuk Terbaru</h2>
        <table>
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Pelapor</th>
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
                        <td>{{ $item->nama_pelapor }}</td>
                        <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->keparahanLabel() }}</td>
                        <td><span class="role-badge">{{ $item->statusLabel() }}</span></td>
                        <td><a href="{{ route('rt.verifikasi.show', $item) }}" class="btn btn-primary btn-sm">Periksa</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Tidak ada laporan yang menunggu verifikasi RT.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
