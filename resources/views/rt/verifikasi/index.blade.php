@extends('layouts.app')

@section('title', 'Verifikasi Masuk RT')

@section('content')
    <div class="card">
        <h1>Antrean Verifikasi Masuk (RT)</h1>
        <p style="color: #475569; font-size: 0.9rem; margin-top: 0.25rem;">
            Menampilkan laporan pengaduan warga pada wilayah RT Anda yang menunggu verifikasi.
        </p>

        <table>
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Pelapor</th>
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
                        <td>{{ $item->nama_pelapor }}</td>
                        <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->keparahanLabel() }}</td>
                        <td><span class="role-badge">{{ $item->statusLabel() }}</span></td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('rt.verifikasi.show', $item) }}" class="btn btn-primary btn-sm">Verifikasi</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada antrean verifikasi masuk untuk RT Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $pengaduans->links() }}</div>
    </div>
@endsection
