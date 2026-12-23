@extends('layouts.app')

@section('title', 'Persetujuan & Penanganan')
@section('breadcrumb', 'KADES / PENGADUAN / PENANGANAN')

@section('content')
    <div class="card card-flush">
        <div class="card-header">
            <h2>Perlu Diproses (Antrean Aktif Kepala Desa)</h2>
            <span class="pill"><span class="pill-dot gold"></span> Antrean: {{ $pengaduans->total() }}</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Wilayah</th>
                        <th>Jenis Fasilitas</th>
                        <th>Keparahan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduans as $item)
                        <tr>
                            <td><code>{{ $item->kode_tiket }}</code></td>
                            <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td class="tabular">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('kades.penanganan.show', $item) }}" class="btn btn-primary btn-sm">Detail &amp; Aksi</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Tidak ada antrean penanganan saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengaduans->hasPages())
            <div class="pagination">{{ $pengaduans->links() }}</div>
        @endif
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Riwayat Sudah Ditangani / Selesai</h2>
            <span class="pill"><span class="pill-dot emerald"></span> Total Riwayat: {{ $riwayat->total() }}</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Pelapor</th>
                        <th>Wilayah</th>
                        <th>Jenis Fasilitas</th>
                        <th>Keparahan</th>
                        <th>Status Terkini</th>
                        <th>Catatan Terakhir</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $item)
                        @php
                            $lastLog = $item->logVerifikasis->last();
                        @endphp
                        <tr>
                            <td><code>{{ $item->kode_tiket }}</code></td>
                            <td>{{ $item->nama_pelapor }}</td>
                            <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td>{{ \Illuminate\Support\Str::limit($lastLog?->catatan ?? '-', 60) }}</td>
                            <td class="tabular">{{ $item->updated_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('kades.penanganan.show', $item) }}" class="btn btn-secondary btn-sm">Lihat Detail / Log</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">Belum ada riwayat laporan yang selesai ditangani.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayat->hasPages())
            <div class="pagination">{{ $riwayat->links() }}</div>
        @endif
    </div>
@endsection
