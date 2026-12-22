@extends('layouts.app')

@section('title', 'Master Fasilitas Desa Panggung')
@section('breadcrumb', 'ADMIN / WILAYAH & FASILITAS / MASTER FASILITAS')

@section('header_actions')
    <a href="{{ route('admin.jenis-fasilitas.index') }}" class="btn btn-secondary btn-sm">Jenis Fasilitas</a>
    <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-primary btn-sm">+ Tambah Fasilitas</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot"></span> Total Data Ditampilkan: {{ $fasilitas->total() }}</span>
        <span class="pill"><span class="pill-dot emerald"></span> Jenis Terdaftar: {{ $jenisList->count() }}</span>
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('admin.fasilitas.index') }}" class="toolbar-filters">
            <select name="jenis_fasilitas_id">
                <option value="">-- Semua Jenis --</option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis->id }}" @selected(request('jenis_fasilitas_id') == $jenis->id)>
                        {{ $jenis->nama_jenis }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, atau alamat...">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if (request()->hasAny(['search', 'jenis_fasilitas_id']))
                <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>

        <div class="toolbar-actions">
            <a href="{{ route('admin.jenis-fasilitas.index') }}" class="btn btn-secondary btn-sm">Kelola Jenis</a>
            <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-primary btn-sm">+ Tambah Fasilitas</a>
        </div>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Daftar Fasilitas Umum</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Fasilitas</th>
                        <th>Jenis</th>
                        <th>Wilayah (Dusun / RT)</th>
                        <th>Kondisi Awal</th>
                        <th>Koordinat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fasilitas as $item)
                        <tr>
                            <td><code>{{ $item->kode_fasilitas }}</code></td>
                            <td>
                                <strong>{{ $item->nama_fasilitas }}</strong><br>
                                <small style="color: #52635A;">{{ $item->alamat_lokasi }}</small>
                            </td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                            <td><span class="badge badge-active">{{ $item->kondisi_awal }}</span></td>
                            <td class="tabular">
                                @if ($item->latitude && $item->longitude)
                                    <small>{{ $item->latitude }}, {{ $item->longitude }}</small>
                                @else
                                    <small style="color: #94a3b8;">Belum diisi</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.fasilitas.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.fasilitas.destroy', $item) }}" class="inline-form" onsubmit="return confirm('Hapus data fasilitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada data fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($fasilitas->hasPages())
            <div class="pagination">{{ $fasilitas->links() }}</div>
        @endif
    </div>

    <div class="card">
        <h2>Import Data Fasilitas (CSV / Excel CSV)</h2>
        <p style="font-size: 0.875rem; color: #52635A; margin-top: 0;">
            Unggah file <code>.csv</code> (pemisah koma atau titik koma dari Excel) untuk standarisasi data lama Desa Panggung.
            Jika <code>kode_fasilitas</code> sudah ada, data akan diperbarui otomatis.
        </p>

        @if (session('import_errors'))
            <div class="alert alert-error">
                <strong>Catatan baris yang dilewati:</strong>
                <ul style="margin: 0.4rem 0 0; padding-left: 1.2rem;">
                    @foreach (session('import_errors') as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.fasilitas.import') }}" enctype="multipart/form-data" style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
            @csrf
            <input type="file" name="file" accept=".csv,.txt" required style="max-width: 300px;">
            <button type="submit" class="btn btn-primary btn-sm">Import CSV</button>
            <a href="{{ route('admin.fasilitas.template') }}" class="btn btn-secondary btn-sm">Unduh Template CSV</a>
        </form>
    </div>
@endsection
