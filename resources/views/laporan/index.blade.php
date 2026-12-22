@extends('layouts.app')

@section('title', 'Laporan & Ekspor')

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Laporan &amp; Ekspor Pengaduan Fasilitas</h1>
                <p style="margin: 0; color: #475569; font-size: 0.9rem;">
                    Saring laporan berdasarkan jenis fasilitas, dusun, status, dan rentang tanggal untuk ekspor CSV atau cetak.
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('laporan.csv', request()->query()) }}" class="btn btn-primary btn-sm">Ekspor CSV</a>
                <a href="{{ route('laporan.cetak', request()->query()) }}" target="_blank" class="btn btn-secondary btn-sm">Tampilan Cetak / PDF</a>
            </div>
        </div>

        <form method="GET" action="{{ route('laporan.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(165px, 1fr)); gap: 0.65rem; margin-bottom: 1rem;">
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

            <select name="status">
                <option value="">-- Semua Status --</option>
                @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" title="Tanggal Mulai" style="padding: 0.45rem; border: 1px solid #cbd5e1; border-radius: 0.4rem;">
            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" title="Tanggal Selesai" style="padding: 0.45rem; border: 1px solid #cbd5e1; border-radius: 0.4rem;">

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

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
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>{{ $item->nama_pelapor }}</td>
                        <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                        <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->keparahanLabel() }}</td>
                        <td><span class="role-badge">{{ $item->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada data pengaduan untuk kriteria filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $pengaduans->links() }}</div>
    </div>
@endsection
