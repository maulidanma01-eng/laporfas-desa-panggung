@extends('layouts.app')

@section('title', 'Status Laporan Saya')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Status Laporan Saya</h1>
            <a href="{{ route('warga.pengaduan.create') }}" class="btn btn-primary">+ Buat Pengaduan</a>
        </div>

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
                                <br><small style="color: #64748b;">{{ $item->fasilitas->nama_fasilitas }}</small>
                            @endif
                        </td>
                        <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                        <td>{{ $item->keparahanLabel() }}</td>
                        <td><span class="role-badge">{{ $item->statusLabel() }}</span></td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('warga.pengaduan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada laporan pengaduan yang Anda kirim.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $pengaduans->links() }}
        </div>
    </div>
@endsection
