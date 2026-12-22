@extends('layouts.app')

@section('title', 'Master Wilayah (Dusun & RT)')
@section('breadcrumb', 'ADMIN / WILAYAH / MASTER WILAYAH')

@section('header_actions')
    <a href="{{ route('admin.wilayah.dusun.create') }}" class="btn btn-primary btn-sm">+ Tambah Dusun</a>
    <a href="{{ route('admin.wilayah.rt.create') }}" class="btn btn-forest btn-sm">+ Tambah RT</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot"></span> Total Dusun: {{ $dusuns->count() }}</span>
        <span class="pill"><span class="pill-dot emerald"></span> Total RT: {{ $rts->count() }}</span>
        <span class="pill"><span class="pill-dot gold"></span> Total Pengguna Wilayah: {{ $dusuns->sum('users_count') }}</span>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Daftar Dusun Desa Panggung</h2>
            <a href="{{ route('admin.wilayah.dusun.create') }}" class="btn btn-primary btn-sm">+ Tambah Dusun</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Dusun</th>
                        <th>Nama Dusun</th>
                        <th>Jumlah RT</th>
                        <th>Jumlah Pengguna</th>
                        <th>Status Wilayah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dusuns as $idx => $dusun)
                        <tr>
                            <td class="tabular">{{ $idx + 1 }}</td>
                            <td><code>{{ $dusun->kode_dusun }}</code></td>
                            <td><strong>{{ $dusun->nama_dusun }}</strong></td>
                            <td class="tabular">{{ $dusun->rts_count }} RT</td>
                            <td class="tabular">{{ $dusun->users_count }} Pengguna</td>
                            <td><span class="badge badge-active">Aktif</span></td>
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
                            <td colspan="7">Belum ada data dusun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Daftar Rukun Tetangga (RT)</h2>
            <a href="{{ route('admin.wilayah.rt.create') }}" class="btn btn-forest btn-sm">+ Tambah RT</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Dusun</th>
                        <th>Nomor RT</th>
                        <th>Nama Ketua RT</th>
                        <th>Pengguna</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rts as $idx => $rt)
                        <tr>
                            <td class="tabular">{{ $idx + 1 }}</td>
                            <td>{{ $rt->dusun->nama_dusun ?? '-' }}</td>
                            <td class="tabular"><strong>RT {{ $rt->nomor_rt }}</strong></td>
                            <td>{{ $rt->nama_ketua_rt }}</td>
                            <td class="tabular">{{ $rt->users_count }} Orang</td>
                            <td class="tabular">{{ $rt->fasilitas_count }} Unit</td>
                            <td><span class="badge badge-active">Terdata</span></td>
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
                            <td colspan="8">Belum ada data RT.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
