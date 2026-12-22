@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Kelola Pengguna</h1>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." style="max-width: 240px;">
            <select name="role" style="max-width: 180px;">
                <option value="">-- Semua Role --</option>
                @foreach (['admin', 'kades', 'kadus', 'rt', 'warga'] as $r)
                    <option value="{{ $r }}" @selected(request('role') === $r)>{{ strtoupper($r) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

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
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->no_hp ?? '-' }}</td>
                        <td><span class="role-badge">{{ $item->role }}</span></td>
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

        <div class="pagination">{{ $users->links() }}</div>
    </div>
@endsection
