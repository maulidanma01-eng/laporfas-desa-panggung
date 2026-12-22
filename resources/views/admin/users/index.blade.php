@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('breadcrumb', 'ADMIN / MANAJEMEN / KELOLA PENGGUNA')

@section('header_actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">+ Tambah Pengguna</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot"></span> Total Akun: {{ $users->total() }}</span>
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('admin.users.index') }}" class="toolbar-filters">
            <select name="role">
                <option value="">-- Semua Role --</option>
                @foreach (['admin', 'kades', 'kadus', 'rt', 'warga'] as $r)
                    <option value="{{ $r }}" @selected(request('role') === $r)>{{ strtoupper($r) }}</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email...">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if (request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>

        <div class="toolbar-actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">+ Tambah Pengguna</a>
        </div>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Daftar Akun Pengguna</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Wilayah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->email }}</td>
                            <td class="tabular">{{ $item->no_hp ?? '-' }}</td>
                            <td><span class="badge badge-active">{{ strtoupper($item->role) }}</span></td>
                            <td>
                                @if ($item->dusun)
                                    {{ $item->dusun->nama_dusun }}
                                    @if ($item->rt)
                                        / RT {{ $item->rt->nomor_rt }}
                                    @endif
                                @else
                                    <small style="color: #94a3b8;">Tingkat Desa</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.users.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                @if ($item->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" class="inline-form" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="pagination">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
