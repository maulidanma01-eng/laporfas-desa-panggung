@extends('layouts.app')

@section('title', 'Master Wilayah (Dusun & RT)')
@section('breadcrumb', 'ADMIN / WILAYAH / MASTER WILAYAH')

@section('header_actions')
    <a href="{{ route('admin.wilayah.dusun.create') }}" class="btn btn-primary btn-sm">+ Tambah Dusun</a>
    <a href="{{ route('admin.wilayah.rt.create') }}" class="btn btn-forest btn-sm">+ Tambah RT</a>
@endsection

@section('content')
    <div class="card card-flush">
        <div class="card-header">
            <h2>Daftar Dusun Desa Panggung</h2>
            <span style="font-size: 0.82rem; color: #52635A;">{{ $dusuns->count() }} dusun terdata</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Dusun</th>
                        <th>Jumlah RT</th>
                        <th>Akun / Pengguna</th>
                        <th>Pengaduan Aktif</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dusuns as $idx => $dusun)
                        @php
                            $dusunLocked = $dusun->rts_count > 0 || $dusun->users_count > 0;
                        @endphp
                        <tr>
                            <td class="tabular">{{ $idx + 1 }}</td>
                            <td><code>{{ $dusun->kode_dusun }}</code></td>
                            <td><strong>{{ $dusun->nama_dusun }}</strong></td>
                            <td class="tabular">{{ $dusun->rts_count }} RT</td>
                            <td class="tabular">{{ $dusun->users_count }} akun</td>
                            <td class="tabular">
                                @if ($dusun->pengaduan_aktif_count > 0)
                                    <span class="badge badge-diterima">{{ $dusun->pengaduan_aktif_count }} laporan aktif</span>
                                @else
                                    <span style="color: #52635A;">Tidak ada</span>
                                @endif
                            </td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('admin.wilayah.dusun.edit', $dusun) }}" class="btn btn-secondary btn-sm">Edit</a>
                                @if ($dusunLocked)
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-sm"
                                        disabled
                                        title="Tidak dapat dihapus karena masih memiliki data RT atau akun pengguna"
                                        style="opacity: 0.55; cursor: not-allowed;"
                                    >
                                        Hapus
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('admin.wilayah.dusun.destroy', $dusun) }}" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus dusun {{ $dusun->nama_dusun }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada data dusun. Klik "+ Tambah Dusun" di kanan atas untuk menambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <div>
                <h2>Daftar Rukun Tetangga (RT)</h2>
                <span style="font-size: 0.82rem; color: #52635A;">Menampilkan {{ $rts->count() }} RT</span>
            </div>

            <form method="GET" action="{{ route('admin.wilayah.index') }}" class="toolbar-filters" style="flex: 0 1 auto;">
                <select name="dusun_id" aria-label="Filter Dusun">
                    <option value="">-- Semua Dusun --</option>
                    @foreach ($dusuns as $dusun)
                        <option value="{{ $dusun->id }}" @selected(request('dusun_id') == $dusun->id)>{{ $dusun->nama_dusun }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor RT / ketua RT...">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                @if (request()->hasAny(['dusun_id', 'q']))
                    <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                @endif
            </form>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Dusun</th>
                        <th>Nomor RT</th>
                        <th>Ketua RT</th>
                        <th>Status Akun RT</th>
                        <th>Pengguna Terkait</th>
                        <th>Fasilitas</th>
                        <th>Catatan Lapangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rts as $idx => $rt)
                        @php
                            $rtLocked = $rt->users_count > 0 || $rt->fasilitas_count > 0 || $rt->pengaduans_count > 0;
                            $notes = [];
                            if ($rt->rt_accounts_count === 0) {
                                $notes[] = 'Perlu akun login Ketua RT';
                            }
                            if (trim((string) $rt->nama_ketua_rt) === '') {
                                $notes[] = 'Nama ketua RT kosong';
                            }
                            if ($rt->fasilitas_count === 0) {
                                $notes[] = 'Belum ada fasilitas terdata';
                            }
                        @endphp
                        <tr>
                            <td class="tabular">{{ $idx + 1 }}</td>
                            <td>{{ $rt->dusun->nama_dusun ?? '-' }}</td>
                            <td class="tabular"><strong>RT {{ $rt->nomor_rt }}</strong></td>
                            <td>{{ $rt->nama_ketua_rt ?: '-' }}</td>
                            <td>
                                @if ($rt->rt_accounts_count > 0)
                                    <span class="badge badge-active">Ada akun RT</span>
                                @else
                                    <span class="badge badge-diterima">Belum ada akun RT</span>
                                @endif
                            </td>
                            <td class="tabular">{{ $rt->users_count }} pengguna</td>
                            <td class="tabular">{{ $rt->fasilitas_count }} unit</td>
                            <td>
                                @if ($notes === [])
                                    <span style="color: #065F46;">Lengkap</span>
                                @else
                                    <span style="color: #92400E;">{{ implode(' • ', $notes) }}</span>
                                @endif
                            </td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('admin.wilayah.rt.edit', $rt) }}" class="btn btn-secondary btn-sm">Edit</a>
                                @if ($rtLocked)
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-sm"
                                        disabled
                                        title="Tidak dapat dihapus karena masih terikat pengguna, fasilitas, atau pengaduan"
                                        style="opacity: 0.55; cursor: not-allowed;"
                                    >
                                        Hapus
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('admin.wilayah.rt.destroy', $rt) }}" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus RT {{ $rt->nomor_rt }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">Tidak ada data RT yang cocok dengan pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
