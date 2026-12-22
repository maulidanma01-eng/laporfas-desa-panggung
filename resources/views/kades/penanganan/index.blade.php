@extends('layouts.app')

@section('title', 'Persetujuan & Penanganan')
@section('breadcrumb', 'KADES / PENGADUAN / PENANGANAN')

@section('content')
    <div class="card card-flush">
        <div class="card-header">
            <h2>Persetujuan &amp; Penanganan Laporan</h2>
            <span class="pill"><span class="pill-dot gold"></span> Antrean: {{ $pengaduans->total() }}</span>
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
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td class="tabular">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('kades.penanganan.show', $item) }}" class="btn btn-primary btn-sm">Detail &amp; Aksi</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Tidak ada antrean penanganan saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengaduans->hasPages())
            <div class="pagination">{{ $pengaduans->links() }}</div>
        @endif
    </div>
@endsection
