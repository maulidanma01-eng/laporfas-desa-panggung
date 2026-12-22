@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'ADMIN / DASHBOARD')

@section('header_actions')
    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-primary btn-sm">Master Fasilitas</a>
    <a href="{{ route('laporan.index') }}" class="btn btn-forest btn-sm">Laporan &amp; Ekspor</a>
@endsection

@section('content')
    <div class="summary-pills">
        <span class="pill"><span class="pill-dot"></span> Total Fasilitas: {{ $totalFasilitas }}</span>
        <span class="pill"><span class="pill-dot emerald"></span> Total Pengaduan: {{ $totalPengaduan }}</span>
        <span class="pill"><span class="pill-dot"></span> Total Pengguna: {{ $totalPengguna }}</span>
        <span class="pill"><span class="pill-dot gold"></span> Antrean RT: {{ $antreanRt }}</span>
        <span class="pill"><span class="pill-dot gold"></span> Antrean Kadus: {{ $antreanKadus }}</span>
        <span class="pill"><span class="pill-dot danger"></span> Antrean Kades: {{ $antreanKades }}</span>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.25rem;">
        <div class="card card-flush">
            <div class="card-header">
                <h2>Laporan per Status</h2>
                <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary btn-sm">Semua Pengaduan</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                            <tr>
                                <td><span class="badge badge-{{ $key }}">{{ $label }}</span></td>
                                <td class="tabular"><strong>{{ (int) ($statusCounts[$key] ?? 0) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-flush">
            <div class="card-header">
                <h2>Laporan per Tingkat Keparahan</h2>
                <a href="{{ route('peta.index') }}" class="btn btn-secondary btn-sm">Peta Kerusakan</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tingkat Keparahan</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (\App\Models\Pengaduan::KEPARAHAN_LABELS as $key => $label)
                            <tr>
                                <td><span class="badge badge-{{ $key }}">{{ $label }}</span></td>
                                <td class="tabular"><strong>{{ (int) ($keparahanCounts[$key] ?? 0) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
