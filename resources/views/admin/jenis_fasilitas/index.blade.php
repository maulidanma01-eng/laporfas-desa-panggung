@extends('layouts.app')

@section('title', 'Master Jenis Fasilitas')
@section('breadcrumb', 'ADMIN / WILAYAH & FASILITAS / JENIS FASILITAS')

@section('header_actions')
    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary btn-sm">Master Fasilitas</a>
    <a href="{{ route('admin.jenis-fasilitas.create') }}" class="btn btn-primary btn-sm">+ Tambah Jenis</a>
@endsection

@section('content')
    <div class="card card-flush">
        <div class="card-header">
            <h2>Daftar Jenis Fasilitas</h2>
            <a href="{{ route('admin.jenis-fasilitas.create') }}" class="btn btn-primary btn-sm">+ Tambah Jenis</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Jenis</th>
                        <th>Ikon Marker</th>
                        <th>Warna Marker</th>
                        <th>Jumlah Fasilitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jenisFasilitas as $item)
                        <tr>
                            <td><strong>{{ $item->nama_jenis }}</strong></td>
                            <td><code>{{ $item->ikon_marker }}</code></td>
                            <td>
                                <span class="color-dot" style="background: {{ $item->warna_marker }}"></span>
                                <code>{{ $item->warna_marker }}</code>
                            </td>
                            <td class="tabular">{{ $item->fasilitas_count }} Unit</td>
                            <td>
                                <a href="{{ route('admin.jenis-fasilitas.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.jenis-fasilitas.destroy', $item) }}" class="inline-form" onsubmit="return confirm('Hapus jenis fasilitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada data jenis fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jenisFasilitas->hasPages())
            <div class="pagination">{{ $jenisFasilitas->links() }}</div>
        @endif
    </div>
@endsection
