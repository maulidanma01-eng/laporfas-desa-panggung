@extends('layouts.app')

@section('title', 'Monitoring Laporan')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Monitoring Semua Laporan</h1>
            <form method="GET" action="{{ route('kades.monitoring.index') }}" style="display: flex; gap: 0.5rem; align-items: center;">
                <select name="status" style="max-width: 220px;">
                    <option value="">-- Semua Status --</option>
                    @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Pelapor</th>
                    <th>Wilayah</th>
                    <th>Jenis Fasilitas</th>
                    <th>Keparahan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengaduans as $item)
                    <tr>
                        <td><code>{{ $item->kode_tiket }}</code></td>
                        <td>{{ $item->nama_pelapor }}</td>
                        <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                        <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->keparahanLabel() }}</td>
                        <td><span class="role-badge">{{ $item->statusLabel() }}</span></td>
                        <td><a href="{{ route('kades.penanganan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada laporan pengaduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $pengaduans->links() }}</div>
    </div>
@endsection
