@extends('layouts.app')

@section('title', 'Master Wilayah')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Data Dusun Desa Panggung</h1>
            <a href="{{ route('admin.wilayah.dusun.create') }}" class="btn btn-primary">+ Tambah Dusun</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode Dusun</th>
                    <th>Nama Dusun</th>
                    <th>Jumlah RT</th>
                    <th>Jumlah Pengguna</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dusuns as $dusun)
                    <tr>
                        <td><code>{{ $dusun->kode_dusun }}</code></td>
                        <td>{{ $dusun->nama_dusun }}</td>
                        <td>{{ $dusun->rts_count }}</td>
                        <td>{{ $dusun->users_count }}</td>
                        <td>
                            <a href="{{ route('admin.wilayah.dusun.edit', $dusun) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.wilayah.dusun.destroy', $dusun) }}" class="inline-form" onsubmit="return confirm('Hapus dusun ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data dusun.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="flex-between">
            <h1>Data RT</h1>
            <a href="{{ route('admin.wilayah.rt.create') }}" class="btn btn-primary">+ Tambah RT</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Dusun</th>
                    <th>Nomor RT</th>
                    <th>Nama Ketua RT</th>
                    <th>Pengguna</th>
                    <th>Fasilitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rts as $rt)
                    <tr>
                        <td>{{ $rt->dusun->nama_dusun ?? '-' }}</td>
                        <td>RT {{ $rt->nomor_rt }}</td>
                        <td>{{ $rt->nama_ketua_rt }}</td>
                        <td>{{ $rt->users_count }}</td>
                        <td>{{ $rt->fasilitas_count }}</td>
                        <td>
                            <a href="{{ route('admin.wilayah.rt.edit', $rt) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.wilayah.rt.destroy', $rt) }}" class="inline-form" onsubmit="return confirm('Hapus RT ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada data RT.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
