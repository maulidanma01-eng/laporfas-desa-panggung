@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Dashboard Admin Desa Panggung</h1>
                <p style="margin: 0; color: #475569; font-size: 0.9rem;">
                    Rekapitulasi fasilitas umum, pengaduan masyarakat, dan antrean verifikasi berjenjang.
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-primary btn-sm">Master Fasilitas</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Kelola Pengguna</a>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary btn-sm">Laporan &amp; Ekspor</a>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 1rem; margin-bottom: 1.25rem;">
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Total Fasilitas</div>
            <div style="font-size: 1.75rem; font-weight: 700;">{{ $totalFasilitas }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Total Pengaduan</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f766e;">{{ $totalPengaduan }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Total Pengguna</div>
            <div style="font-size: 1.75rem; font-weight: 700;">{{ $totalPengguna }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Antrean Verifikasi RT</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #b45309;">{{ $antreanRt }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Antrean Verifikasi Kadus</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #b45309;">{{ $antreanKadus }}</div>
        </div>
        <div class="card" style="margin-bottom: 0;">
            <div style="font-size: 0.85rem; color: #475569;">Antrean Penanganan Kades</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0369a1;">{{ $antreanKades }}</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem;">
        <div class="card">
            <h2>Laporan per Status</h2>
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
                            <td>{{ $label }}</td>
                            <td><strong>{{ (int) ($statusCounts[$key] ?? 0) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Laporan per Tingkat Keparahan</h2>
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
                            <td>{{ $label }}</td>
                            <td><strong>{{ (int) ($keparahanCounts[$key] ?? 0) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
