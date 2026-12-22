@extends('layouts.app')

@section('title', 'Persetujuan & Penanganan')

@section('content')
    <div class="card">
        <h1>Persetujuan &amp; Penanganan Laporan</h1>
        <p style="color: #475569; font-size: 0.9rem; margin-top: 0.25rem;">
            Daftar laporan yang telah terverifikasi berjenjang (RT &rarr; Kadus) atau sedang dalam proses penanganan.
        </p>

        <table>
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Wilayah</th>
                    <th>Jenis Fasilitas</th>
                    <th>Keparahan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengaduans as $item)
                    <tr>
                        <td><code>{{ $item->kode_tiket }}</code></td>
                        <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                        <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->keparahanLabel() }}</td>
                        <td><span class="role-badge">{{ $item->statusLabel() }}</span></td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('kades.penanganan.show', $item) }}" class="btn btn-primary btn-sm">Detail &amp; Aksi</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada antrean penanganan saat ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $pengaduans->links() }}</div>
    </div>
@endsection
