@extends('layouts.app')

@section('title', 'Semua Pengaduan')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Semua Pengaduan Masyarakat</h1>
            <a href="{{ route('laporan.index', request()->only(['jenis_fasilitas_id', 'dusun_id', 'status'])) }}" class="btn btn-secondary btn-sm">Buka Laporan &amp; Ekspor</a>
        </div>

        <form method="GET" action="{{ route('admin.pengaduan.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 0.65rem; margin-bottom: 1rem;">
            <select name="jenis_fasilitas_id">
                <option value="">-- Semua Jenis Fasilitas --</option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis->id }}" @selected(request('jenis_fasilitas_id') == $jenis->id)>{{ $jenis->nama_jenis }}</option>
                @endforeach
            </select>

            <select name="dusun_id">
                <option value="">-- Semua Dusun --</option>
                @foreach ($dusunList as $dusun)
                    <option value="{{ $dusun->id }}" @selected(request('dusun_id') == $dusun->id)>{{ $dusun->nama_dusun }}</option>
                @endforeach
            </select>

            <select name="rt_id">
                <option value="">-- Semua RT --</option>
                @foreach ($rtList as $rt)
                    <option value="{{ $rt->id }}" @selected(request('rt_id') == $rt->id)>{{ $rt->dusun->nama_dusun ?? '-' }} / RT {{ $rt->nomor_rt }}</option>
                @endforeach
            </select>

            <select name="status">
                <option value="">-- Semua Status --</option>
                @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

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
                        <td><a href="{{ route('admin.pengaduan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada laporan pengaduan yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $pengaduans->links() }}</div>
    </div>
@endsection
