@extends('layouts.app')

@section('title', 'Dashboard Ketua RT')
@section('breadcrumb', 'RT / DASHBOARD — ' . ($user->rt->dusun->nama_dusun ?? '-') . ' / RT ' . ($user->rt->nomor_rt ?? '-'))

@section('header_actions')
    <a href="{{ route('rt.verifikasi.index') }}" class="btn btn-primary btn-sm">Buka Verifikasi Masuk</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot gold"></span> Menunggu Verifikasi RT: {{ $antreanCount }}</span>
        <span class="pill"><span class="pill-dot emerald"></span> Diteruskan ke Kadus: {{ $diteruskanCount }}</span>
        <span class="pill"><span class="pill-dot danger"></span> Ditolak: {{ $ditolakCount }}</span>
    </div>

    <div class="card card-flush">
        <div class="card-header">
            <h2>Antrean Verifikasi Masuk Terbaru</h2>
            <a href="{{ route('peta.index') }}" class="btn btn-secondary btn-sm">Lihat Peta</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Pelapor</th>
                        <th>Jenis Fasilitas</th>
                        <th>Keparahan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($antreanTerbaru as $item)
                        <tr>
                            <td><code>{{ $item->kode_tiket }}</code></td>
                            <td>{{ $item->nama_pelapor }}</td>
                            <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                            <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            <td><a href="{{ route('rt.verifikasi.show', $item) }}" class="btn btn-primary btn-sm">Periksa</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Tidak ada laporan yang menunggu verifikasi RT.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
