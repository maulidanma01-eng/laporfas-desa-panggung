@extends('layouts.app')

@section('title', 'Verifikasi Masuk Kadus')
@section('breadcrumb', 'KADUS / PENGADUAN / VERIFIKASI MASUK')

@section('content')
    <div class="card card-flush">
        <div class="card-header">
            <h2>Perlu Diproses (Antrean Aktif Kepala Dusun)</h2>
            <span class="pill"><span class="pill-dot gold"></span> Antrean: {{ $pengaduans->total() }}</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>RT</th>
                        <th>Pelapor</th>
                        <th>Jenis Fasilitas</th>
                        <th>Keparahan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduans as $item)
                        <tr>
                            <td><code>{{ $item->kode_tiket }}</code></td>
                            <td class="tabular">RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                            <td>{{ $item->nama_pelapor }}</td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td><a href="{{ route('kadus.verifikasi.show', $item) }}" class="btn btn-primary btn-sm">Verifikasi</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Tidak ada antrean verifikasi masuk untuk dusun Anda.</td>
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
            <h2>Riwayat Diproses / Sudah Diverifikasi Kadus</h2>
            <span class="pill"><span class="pill-dot emerald"></span> Total Riwayat: {{ $riwayat->total() }}</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>RT</th>
                        <th>Pelapor</th>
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
                            <td class="tabular">RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                            <td>{{ $item->nama_pelapor }}</td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td>{{ \Illuminate\Support\Str::limit($lastLog?->catatan ?? '-', 60) }}</td>
                            <td class="tabular">{{ $item->updated_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('kadus.verifikasi.show', $item) }}" class="btn btn-secondary btn-sm">Lihat Detail / Log</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">Belum ada riwayat laporan yang diproses Kepala Dusun.</td>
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
