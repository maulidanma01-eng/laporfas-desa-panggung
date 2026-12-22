@extends('layouts.app')

@section('title', 'Laporan & Ekspor')
@section('breadcrumb', 'MANAJEMEN / LAPORAN & EKSPOR')

@section('header_actions')
    <a href="{{ route('laporan.csv', request()->query()) }}" class="btn btn-primary btn-sm">Ekspor CSV</a>
    <a href="{{ route('laporan.cetak', request()->query()) }}" target="_blank" class="btn btn-forest btn-sm">Tampilan Cetak / PDF</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot"></span> Total Data Laporan: {{ $pengaduans->total() }}</span>
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('laporan.index') }}" class="toolbar-filters">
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

            <select name="status">
                <option value="">-- Semua Status --</option>
                @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" title="Tanggal Mulai">
            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" title="Tanggal Selesai">

            <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        </form>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Rekapitulasi Laporan Pengaduan</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Wilayah</th>
                        <th>Jenis Fasilitas</th>
                        <th>Keparahan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduans as $item)
                        <tr>
                            <td><code>{{ $item->kode_tiket }}</code></td>
                            <td class="tabular">{{ $item->created_at->format('d/m/Y') }}</td>
                            <td>{{ $item->nama_pelapor }}</td>
                            <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Tidak ada data pengaduan untuk kriteria filter ini.</td>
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
