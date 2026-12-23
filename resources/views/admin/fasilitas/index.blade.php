@extends('layouts.app')

@section('title', 'Master Fasilitas Desa Panggung')
@section('breadcrumb', 'ADMIN / WILAYAH & FASILITAS / MASTER FASILITAS')

@section('header_actions')
    <a href="{{ route('admin.jenis-fasilitas.index') }}" class="btn btn-secondary btn-sm">Kelola Jenis</a>
    <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-primary btn-sm">+ Tambah Fasilitas</a>
@endsection

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.fasilitas.index') }}" class="toolbar-filters">
            <select name="jenis_fasilitas_id" aria-label="Filter Jenis Fasilitas">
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
    </div>

    @if (session('import_errors'))
        <div class="alert alert-error">
            <strong>Catatan baris yang dilewati saat import:</strong>
            <ul style="margin: 0.4rem 0 0; padding-left: 1.2rem;">
                @foreach (session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-flush">
        <div class="card-header">
            <div>
                <h2>Daftar Fasilitas Umum</h2>
                <span style="font-size: 0.82rem; color: #52635A;">Menampilkan {{ $fasilitas->total() }} unit fasilitas</span>
            </div>

            <details @if (session('import_errors')) open @endif style="font-size: 0.85rem;">
                <summary style="cursor: pointer; font-weight: 600; color: #065F46; list-style: none;">
                    Import Data CSV
                </summary>
                <div style="margin-top: 0.75rem; padding: 0.85rem 1rem; background: #F7F9F8; border: 1px solid #E3EAE6; border-radius: 0.55rem;">
                    <p style="margin: 0 0 0.6rem; font-size: 0.82rem; color: #52635A;">
                        Unggah file <code>.csv</code> (pemisah koma atau titik koma dari Excel). Data dengan <code>kode_fasilitas</code> yang sama akan diperbarui otomatis.
                    </p>
                    <form method="POST" action="{{ route('admin.fasilitas.import') }}" enctype="multipart/form-data" style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                        @csrf
                        <input type="file" name="file" accept=".csv,.txt" required style="max-width: 260px;">
                        <button type="submit" class="btn btn-primary btn-sm">Import CSV</button>
                        <a href="{{ route('admin.fasilitas.template') }}" class="btn btn-secondary btn-sm">Unduh Template CSV</a>
                    </form>
                </div>
            </details>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Fasilitas</th>
                        <th>Alamat Lokasi</th>
                        <th>Jenis</th>
                        <th>Dusun</th>
                        <th>RT</th>
                        <th>Kondisi Awal</th>
                        <th>Koordinat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fasilitas as $item)
                        @php
                            $isBound = ($item->pengaduans_count ?? 0) > 0;
                        @endphp
                        <tr>
                            <td class="tabular">{{ $item->kode_fasilitas }}</td>
                            <td>{{ $item->nama_fasilitas }}</td>
                            <td>{{ $item->alamat_lokasi }}</td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td>{{ $item->rt->dusun->nama_dusun ?? '-' }}</td>
                            <td class="tabular">RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                            <td><span class="badge badge-active">{{ $item->kondisi_awal }}</span></td>
                            <td class="tabular" style="white-space: nowrap;">
                                @if ($item->latitude && $item->longitude)
                                    <a href="{{ route('peta.index') }}" style="color: #065F46; text-decoration: none; font-weight: 500;" title="Lihat di Peta Kerusakan">
                                        {{ $item->latitude }}, {{ $item->longitude }}
                                    </a>
                                @else
                                    <span style="color: #52635A;">Belum diisi</span>
                                @endif
                            </td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('admin.fasilitas.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                @if ($isBound)
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-sm"
                                        disabled
                                        title="Tidak dapat dihapus karena masih terikat {{ $item->pengaduans_count }} pengaduan"
                                        style="opacity: 0.55; cursor: not-allowed;"
                                    >
                                        Hapus
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('admin.fasilitas.destroy', $item) }}" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus fasilitas {{ $item->kode_fasilitas }} - {{ $item->nama_fasilitas }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">Belum ada data fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($fasilitas->hasPages())
            <div class="pagination">{{ $fasilitas->links() }}</div>
        @endif
    </div>
@endsection
