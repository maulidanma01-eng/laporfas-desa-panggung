@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Sistem Informasi & Pengaduan Fasilitas Desa Panggung')

@section('header_actions')
    <form method="GET" action="{{ route('admin.dashboard') }}" class="no-print" style="margin: 0;">
        <select name="periode" onchange="this.form.submit()" aria-label="Filter Periode" style="min-width: 175px; font-weight: 600;">
            <option value="all" @selected($periode === 'all')>Semua Periode</option>
            <option value="30d" @selected($periode === '30d')>30 Hari Terakhir</option>
            <option value="6m" @selected($periode === '6m')>6 Bulan Terakhir</option>
        </select>
    </form>
@endsection

@section('content')
    @php
        $statusColors = [
            'diterima' => '#F59E0B',
            'verifikasi_rt' => '#D97706',
            'verifikasi_kadus' => '#B45309',
            'terverifikasi' => '#10B981',
            'diproses' => '#059669',
            'selesai' => '#0F5132',
            'ditolak' => '#DC2626',
        ];

        $donutTotal = max(1, $totalPengaduan);
        $radius = 60;
        $circumference = 2 * M_PI * $radius;
        $offset = 0;

        $ringanCount = (int) ($keparahanCounts['ringan'] ?? 0);
        $sedangCount = (int) ($keparahanCounts['sedang'] ?? 0);
        $beratCount = (int) ($keparahanCounts['berat'] ?? 0);
        $keparahanTotal = max(1, $ringanCount + $sedangCount + $beratCount);

        $maxTrend = max(1, collect($monthlyTrend)->max('count') ?? 1);
        $svgW = 460;
        $svgH = 190;
        $padL = 36;
        $padR = 18;
        $padT = 18;
        $padB = 34;
        $plotW = $svgW - $padL - $padR;
        $plotH = $svgH - $padT - $padB;
        $pointCount = count($monthlyTrend);

        $points = [];
        foreach ($monthlyTrend as $idx => $item) {
            $x = $pointCount > 1 ? $padL + ($idx / ($pointCount - 1)) * $plotW : $padL + ($plotW / 2);
            $y = $padT + $plotH - (($item['count'] / $maxTrend) * $plotH);
            $points[] = [
                'x' => round($x, 1),
                'y' => round($y, 1),
                'label' => $item['label'],
                'count' => $item['count'],
            ];
        }
        $polylineStr = implode(' ', array_map(fn ($p) => "{$p['x']},{$p['y']}", $points));
        $areaStr = $polylineStr . ' ' . end($points)['x'] . ',' . ($padT + $plotH) . ' ' . $points[0]['x'] . ',' . ($padT + $plotH);
    @endphp

    {{-- Baris 1: 4 KPI Card --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1.25rem;">
        <div class="card" style="margin-bottom: 0; border-top: 3px solid #0F5132;">
            <div style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748B;">Total Pengaduan</div>
            <div class="tabular" style="font-size: 1.9rem; font-weight: 700; color: #0F5132; margin-top: 0.25rem;">{{ $totalPengaduan }}</div>
            <div style="font-size: 0.78rem; color: #52635A; margin-top: 0.2rem;">Laporan masuk desa</div>
        </div>

        <div class="card" style="margin-bottom: 0; border-top: 3px solid #D97706;">
            <div style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748B;">Terverifikasi &amp; Diproses</div>
            <div class="tabular" style="font-size: 1.9rem; font-weight: 700; color: #D97706; margin-top: 0.25rem;">{{ $terverifikasiDiproses }}</div>
            <div style="font-size: 0.78rem; color: #52635A; margin-top: 0.2rem;">Siap &amp; sedang ditangani</div>
        </div>

        <div class="card" style="margin-bottom: 0; border-top: 3px solid #10B981;">
            <div style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748B;">Selesai Ditangani</div>
            <div class="tabular" style="font-size: 1.9rem; font-weight: 700; color: #059669; margin-top: 0.25rem;">{{ $selesaiCount }}</div>
            <div style="font-size: 0.78rem; color: #52635A; margin-top: 0.2rem;">Tuntas diperbaiki</div>
        </div>

        <div class="card" style="margin-bottom: 0; border-top: 3px solid #059669;">
            <div style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748B;">Total Fasilitas Terdaftar</div>
            <div class="tabular" style="font-size: 1.9rem; font-weight: 700; color: #111C16; margin-top: 0.25rem;">{{ $totalFasilitas }}</div>
            <div style="font-size: 0.78rem; color: #52635A; margin-top: 0.2rem;">Aset fasilitas Desa Panggung</div>
        </div>
    </div>

    {{-- Baris 2: 2 Kolom --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.25rem; margin-bottom: 1.25rem;">
        {{-- Kiri: Donut Chart Status Pengaduan --}}
        <div class="card" style="margin-bottom: 0;">
            <h2 style="margin-bottom: 1rem;">Status Pengaduan</h2>
            <div style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap;">
                <svg width="160" height="160" viewBox="0 0 160 160" style="flex-shrink: 0;">
                    <circle cx="80" cy="80" r="{{ $radius }}" fill="none" stroke="#E3EAE6" stroke-width="20" />
                    @if ($totalPengaduan > 0)
                        @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                            @php
                                $val = (int) ($statusCounts[$key] ?? 0);
                                $segment = ($val / $donutTotal) * $circumference;
                                $dashArray = "{$segment} {$circumference}";
                                $dashOffset = -$offset;
                                $offset += $segment;
                            @endphp
                            @if ($val > 0)
                                <circle
                                    cx="80"
                                    cy="80"
                                    r="{{ $radius }}"
                                    fill="none"
                                    stroke="{{ $statusColors[$key] ?? '#64748B' }}"
                                    stroke-width="20"
                                    stroke-dasharray="{{ $dashArray }}"
                                    stroke-dashoffset="{{ $dashOffset }}"
                                    transform="rotate(-90 80 80)"
                                />
                            @endif
                        @endforeach
                    @endif
                    <text x="80" y="76" text-anchor="middle" font-size="24" font-weight="700" fill="#111C16">{{ $totalPengaduan }}</text>
                    <text x="80" y="96" text-anchor="middle" font-size="11" font-weight="600" fill="#64748B">TOTAL</text>
                </svg>

                <div style="flex: 1; min-width: 190px; display: grid; gap: 0.45rem;">
                    @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                        @php
                            $val = (int) ($statusCounts[$key] ?? 0);
                            $pct = $totalPengaduan > 0 ? round(($val / $totalPengaduan) * 100) : 0;
                        @endphp
                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.83rem;">
                            <span style="display: inline-flex; align-items: center; gap: 0.45rem; color: #111C16;">
                                <span style="width: 10px; height: 10px; border-radius: 9999px; background: {{ $statusColors[$key] ?? '#64748B' }}; display: inline-block;"></span>
                                {{ $label }}
                            </span>
                            <span class="tabular" style="color: #52635A;">
                                <strong>{{ $val }}</strong> ({{ $pct }}%)
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Kanan: Ringkasan Tingkat Keparahan & SLA Verifikasi --}}
        <div class="card" style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h2 style="margin-bottom: 1rem;">Ringkasan Tingkat Keparahan &amp; SLA Verifikasi</h2>

                @php
                    $severityBars = [
                        ['label' => 'Ringan', 'count' => $ringanCount, 'color' => '#10B981'],
                        ['label' => 'Sedang', 'count' => $sedangCount, 'color' => '#F59E0B'],
                        ['label' => 'Berat', 'count' => $beratCount, 'color' => '#DC2626'],
                    ];
                @endphp

                <div style="display: grid; gap: 0.75rem; margin-bottom: 1.25rem;">
                    @foreach ($severityBars as $bar)
                        @php
                            $pct = ($ringanCount + $sedangCount + $beratCount) > 0
                                ? round(($bar['count'] / $keparahanTotal) * 100)
                                : 0;
                        @endphp
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.84rem; margin-bottom: 0.25rem;">
                                <strong>{{ $bar['label'] }}</strong>
                                <span class="tabular" style="color: #52635A;">{{ $bar['count'] }} laporan ({{ $pct }}%)</span>
                            </div>
                            <div style="height: 9px; background: #E3EAE6; border-radius: 9999px; overflow: hidden;">
                                <div style="height: 100%; width: {{ $pct }}%; background: {{ $bar['color'] }}; border-radius: 9999px;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div style="padding-top: 0.9rem; border-top: 1px solid #E3EAE6;">
                <div style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748B; margin-bottom: 0.55rem;">
                    Antrean Verifikasi Berjenjang
                </div>
                <div class="summary-pills" style="margin-bottom: 0;">
                    <span class="pill"><span class="pill-dot gold"></span> Antrean RT: {{ $antreanRt }}</span>
                    <span class="pill"><span class="pill-dot gold"></span> Antrean Kadus: {{ $antreanKadus }}</span>
                    <span class="pill"><span class="pill-dot emerald"></span> Penanganan Kades: {{ $antreanKades }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 3: 2 Kolom --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.25rem;">
        {{-- Kiri: Line/Area Chart Tren Pengaduan (6 Bulan Terakhir) --}}
        <div class="card" style="margin-bottom: 0;">
            <h2 style="margin-bottom: 0.85rem;">Tren Pengaduan (6 Bulan Terakhir)</h2>
            <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" style="width: 100%; height: auto; display: block;">
                <defs>
                    <linearGradient id="trendFill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.28" />
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.02" />
                    </linearGradient>
                </defs>

                @for ($g = 0; $g <= 3; $g++)
                    @php
                        $gy = $padT + ($g / 3) * $plotH;
                    @endphp
                    <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="#E3EAE6" stroke-dasharray="3 3" />
                @endfor

                <polygon points="{{ $areaStr }}" fill="url(#trendFill)" />
                <polyline points="{{ $polylineStr }}" fill="none" stroke="#059669" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" />

                @foreach ($points as $pt)
                    <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4" fill="#0F5132" stroke="#FFFFFF" stroke-width="1.5" />
                    <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 8 }}" text-anchor="middle" font-size="10" font-weight="700" fill="#0F5132">{{ $pt['count'] }}</text>
                    <text x="{{ $pt['x'] }}" y="{{ $svgH - 10 }}" text-anchor="middle" font-size="10" fill="#64748B">{{ $pt['label'] }}</text>
                @endforeach
            </svg>
        </div>

        {{-- Kanan: Tabel Pengaduan Terbaru --}}
        <div class="card card-flush" style="margin-bottom: 0;">
            <div class="card-header">
                <h2>Pengaduan Terbaru</h2>
                <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary btn-sm">Lihat Semua &rarr;</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Tiket</th>
                            <th>Wilayah/RT</th>
                            <th>Jenis Fasilitas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPengaduans as $idx => $item)
                            <tr>
                                <td class="tabular">{{ $idx + 1 }}</td>
                                <td>
                                    <a href="{{ route('admin.pengaduan.show', $item) }}" style="text-decoration: none;">
                                        <code>{{ $item->kode_tiket }}</code>
                                    </a>
                                </td>
                                <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                                <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                                <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Belum ada pengaduan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
