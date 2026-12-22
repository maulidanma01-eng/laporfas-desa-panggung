@extends('layouts.app')

@section('title', 'Status Laporan Saya')
@section('breadcrumb', 'WARGA / PENGADUAN / STATUS LAPORAN')

@section('header_actions')
    <a href="{{ route('warga.pengaduan.create') }}" class="btn btn-primary btn-sm">+ Buat Pengaduan</a>
@endsection

@section('content')
    <div class="card card-flush">
        <div class="card-header">
            <h2>Daftar Laporan Saya</h2>
            <a href="{{ route('warga.pengaduan.create') }}" class="btn btn-primary btn-sm">+ Buat Pengaduan</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Jenis Fasilitas</th>
                        <th>Wilayah</th>
                        <th>Keparahan</th>
                        <th>Status</th>
                        <th>Tanggal Lapor</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduans as $item)
                        <tr>
                            <td><code>{{ $item->kode_tiket }}</code></td>
                            <td>
                                <strong>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</strong>
                                @if ($item->fasilitas)
                                    <br><small style="color: #52635A;">{{ $item->fasilitas->nama_fasilitas }}</small>
                                @endif
                            </td>
                            <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td class="tabular">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('warga.pengaduan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada laporan pengaduan yang Anda kirim.</td>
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
