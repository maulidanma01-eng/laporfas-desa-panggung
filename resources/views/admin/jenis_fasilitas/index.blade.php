@extends('layouts.app')

@section('title', 'Master Jenis Fasilitas')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Master Jenis Fasilitas</h1>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary">Master Fasilitas</a>
                <a href="{{ route('admin.jenis-fasilitas.create') }}" class="btn btn-primary">+ Tambah Jenis</a>
            </div>
        </div>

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
                        <td>{{ $item->nama_jenis }}</td>
                        <td><code>{{ $item->ikon_marker }}</code></td>
                        <td>
                            <span class="color-dot" style="background: {{ $item->warna_marker }}"></span>
                            <code>{{ $item->warna_marker }}</code>
                        </td>
                        <td>{{ $item->fasilitas_count }}</td>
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

        <div class="pagination">
            {{ $jenisFasilitas->links() }}
        </div>
    </div>
@endsection
