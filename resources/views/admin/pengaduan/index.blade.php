@extends('layouts.app')

@section('title', 'Semua Pengaduan Masyarakat')
@section('breadcrumb', 'ADMIN / PENGADUAN / SEMUA PENGADUAN')

@section('header_actions')
    <a href="{{ route('laporan.index', request()->only(['jenis_fasilitas_id', 'dusun_id', 'status'])) }}" class="btn btn-forest btn-sm">Ekspor Laporan</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot"></span> Total Ditampilkan: {{ $pengaduans->total() }}</span>
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="toolbar-filters">
            <select name="jenis_fasilitas_id">
                <option value="">-- Semua Jenis --</option>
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

            <select name="tingkat_keparahan">
                <option value="">-- Semua Keparahan --</option>
                @foreach (\App\Models\Pengaduan::KEPARAHAN_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(request('tingkat_keparahan') === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        </form>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Daftar Semua Pengaduan</h2>
        </div>
        <div class="table-wrap">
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
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td><a href="{{ route('admin.pengaduan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Tidak ada laporan pengaduan yang sesuai filter.</td>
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
