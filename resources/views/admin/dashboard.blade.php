@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Sistem Informasi & Pengaduan Fasilitas Desa Panggung')

@section('header_actions')
    <div class="no-print" style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
        <form method="GET" action="{{ route('admin.dashboard') }}" style="display: inline-flex; align-items: center; gap: 0.45rem; margin: 0;">
            <label for="periode" style="margin: 0; font-size: 0.78rem; color: #52635A; white-space: nowrap;">Periode:</label>
            <select id="periode" name="periode" onchange="this.form.submit()" aria-label="Filter Periode" style="min-width: 165px; width: auto; font-weight: 600; padding: 0.42rem 0.65rem;">
                <option value="all" @selected($periode === 'all')>Semua Periode</option>
                <option value="30d" @selected($periode === '30d')>30 Hari Terakhir</option>
                <option value="6m" @selected($periode === '6m')>6 Bulan Terakhir</option>
            </select>
        </form>
        <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-primary btn-sm">Semua Pengaduan</a>
        <a href="{{ route('laporan.index') }}" class="btn btn-forest btn-sm">Ekspor</a>
    </div>
@endsection

@push('styles')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .kpi-card {
        display: block;
        text-decoration: none;
        color: inherit;
        background: #FFFFFF;
        border: 1px solid #E3EAE6;
        border-top: 3px solid #0F5132;
        border-radius: 0.75rem;
        padding: 1.1rem 1.25rem;
        box-shadow: 0 1px 3px rgba(17, 28, 22, 0.03);
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 81, 50, 0.08);
        border-color: #10B981;
    }
    .kpi-label {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748B;
    }
    .kpi-value {
        font-size: 1.85rem;
        font-weight: 700;
        margin-top: 0.2rem;
        line-height: 1.15;
    }
    .kpi-sub {
        font-size: 0.78rem;
        color: #52635A;
        margin-top: 0.3rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
    }
    .legend-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.83rem;
        padding: 0.28rem 0.45rem;
        border-radius: 0.4rem;
        text-decoration: none;
        color: #111C16;
        transition: background 0.12s ease;
    }
    .legend-link:hover {
        background: #F1F6F3;
    }
    .chart-tooltip {
        position: absolute;
        pointer-events: none;
        background: #0F5132;
        color: #FFFFFF;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.32rem 0.58rem;
        border-radius: 0.4rem;
        box-shadow: 0 4px 12px rgba(15, 81, 50, 0.22);
        white-space: nowrap;
        display: none;
        z-index: 10;
    }
    .nowrap {
        white-space: nowrap;
    }
</style>
@endpush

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
        $nonZeroStatuses = collect(\App\Models\Pengaduan::STATUS_LABELS)
            ->filter(fn ($label, $key) => (int) ($statusCounts[$key] ?? 0) > 0)
            ->count();
        $gapSize = $nonZeroStatuses > 1 ? 2.5 : 0;
        $offset = 0;

        $ringanCount = (int) ($keparahanCounts['ringan'] ?? 0);
        $sedangCount = (int) ($keparahanCounts['sedang'] ?? 0);
        $beratCount = (int) ($keparahanCounts['berat'] ?? 0);
        $keparahanTotal = max(1, $ringanCount + $sedangCount + $beratCount);

        $maxTrend = max(1, collect($monthlyTrend)->max('count') ?? 1);
        $svgW = 480;
        $svgH = 215;
        $padL = 42;
        $padR = 26;
        $padT = 26;
        $padB = 38;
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

    {{-- Indikator Konteks Periode Aktif --}}
    <div class="summary-pills">
        <span class="pill">
            <span class="pill-dot emerald"></span>
            Menampilkan: <strong>{{ $periodeLabel }}</strong>
        </span>
        @if ($periode !== 'all')
            <a href="{{ route('admin.dashboard', ['periode' => 'all']) }}" class="pill" style="text-decoration: none; color: #065F46;">
                Reset ke Semua Periode &times;
            </a>
        @endif
    </div>

    {{-- Baris 1: 4 KPI Card (Drill-down) --}}
    <div class="kpi-grid">
        <a href="{{ route('admin.pengaduan.index') }}" class="kpi-card" style="border-top-color: #0F5132;">
            <div class="kpi-label">Total Pengaduan</div>
            <div class="kpi-value tabular" style="color: #0F5132;">{{ $totalPengaduan }}</div>
            <div class="kpi-sub">
                <span>Laporan masuk ({{ $periodeLabel }})</span>
                <span>&rarr;</span>
            </div>
        </a>

        <a href="{{ route('admin.pengaduan.index', ['status' => 'terverifikasi']) }}" class="kpi-card" style="border-top-color: #D97706;">
            <div class="kpi-label">Terverifikasi &amp; Diproses</div>
            <div class="kpi-value tabular" style="color: #D97706;">{{ $terverifikasiDiproses }}</div>
            <div class="kpi-sub">
                <span><strong class="tabular">{{ $terverifikasiDiprosesPct }}%</strong> dari total pengaduan</span>
                <span>&rarr;</span>
            </div>
        </a>

        <a href="{{ route('admin.pengaduan.index', ['status' => 'selesai']) }}" class="kpi-card" style="border-top-color: #10B981;">
            <div class="kpi-label">Selesai Ditangani</div>
            <div class="kpi-value tabular" style="color: #059669;">{{ $selesaiCount }}</div>
            <div class="kpi-sub">
                <span><strong class="tabular">{{ $selesaiPct }}%</strong> rasio tuntas</span>
                <span>&rarr;</span>
            </div>
        </a>

        <a href="{{ route('admin.fasilitas.index') }}" class="kpi-card" style="border-top-color: #059669;">
            <div class="kpi-label">Total Fasilitas Terdaftar</div>
            <div class="kpi-value tabular" style="color: #111C16;">{{ $totalFasilitas }}</div>
            <div class="kpi-sub">
                <span>Master aset Desa Panggung</span>
                <span>&rarr;</span>
            </div>
        </a>
    </div>

    {{-- Baris 2: 2 Kolom --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.25rem; margin-bottom: 1.25rem;">
        {{-- Kiri: Donut Chart Status Pengaduan --}}
        <div class="card" style="margin-bottom: 0; position: relative;">
            <div class="flex-between" style="margin-bottom: 0.85rem;">
                <h2 style="margin: 0;">Status Pengaduan</h2>
                <span style="font-size: 0.76rem; color: #64748B;">Klik status untuk filter</span>
            </div>

            <div id="donut-tooltip" class="chart-tooltip"></div>

            <div style="display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap;">
                <svg width="164" height="164" viewBox="0 0 164 164" style="flex-shrink: 0;">
                    <circle cx="82" cy="82" r="{{ $radius }}" fill="none" stroke="#E3EAE6" stroke-width="20" />
                    @if ($totalPengaduan > 0)
                        @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                            @php
                                $val = (int) ($statusCounts[$key] ?? 0);
                                $pct = round(($val / $donutTotal) * 100, 1);
                                $segment = ($val / $donutTotal) * $circumference;
                                $visibleSegment = max(0, $segment - $gapSize);
                                $dashArray = "{$visibleSegment} {$circumference}";
                                $dashOffset = -$offset;
                                $offset += $segment;
                            @endphp
                            @if ($val > 0)
                                <circle
                                    class="donut-seg"
                                    cx="82"
                                    cy="82"
                                    r="{{ $radius }}"
                                    fill="none"
                                    stroke="{{ $statusColors[$key] ?? '#64748B' }}"
                                    stroke-width="20"
                                    stroke-dasharray="{{ $dashArray }}"
                                    stroke-dashoffset="{{ $dashOffset }}"
                                    transform="rotate(-90 82 82)"
                                    data-tip="{{ $label }}: {{ $val }} ({{ $pct }}%)"
                                    style="cursor: pointer;"
                                >
                                    <title>{{ $label }}: {{ $val }} ({{ $pct }}%)</title>
                                </circle>
                            @endif
                        @endforeach
                    @endif
                    <text x="82" y="78" text-anchor="middle" font-size="24" font-weight="700" fill="#111C16">{{ $totalPengaduan }}</text>
                    <text x="82" y="98" text-anchor="middle" font-size="11" font-weight="600" fill="#64748B">TOTAL</text>
                </svg>

                <div style="flex: 1; min-width: 195px; display: grid; gap: 0.2rem;">
                    @foreach (\App\Models\Pengaduan::STATUS_LABELS as $key => $label)
                        @php
                            $val = (int) ($statusCounts[$key] ?? 0);
                            $pct = $totalPengaduan > 0 ? round(($val / $totalPengaduan) * 100) : 0;
                        @endphp
                        <a href="{{ route('admin.pengaduan.index', ['status' => $key]) }}" class="legend-link">
                            <span style="display: inline-flex; align-items: center; gap: 0.45rem;">
                                <span style="width: 10px; height: 10px; border-radius: 9999px; background: {{ $statusColors[$key] ?? '#64748B' }}; display: inline-block;"></span>
                                {{ $label }}
                            </span>
                            <span class="tabular" style="color: #52635A;">
                                <strong>{{ $val }}</strong> ({{ $pct }}%)
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Kanan: Ringkasan Tingkat Keparahan & Aging Verifikasi --}}
        <div class="card" style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div class="flex-between" style="margin-bottom: 0.9rem;">
                    <h2 style="margin: 0;">Ringkasan Tingkat Keparahan &amp; Aging Verifikasi</h2>
                    @if ($beratCount > 0)
                        <a href="{{ route('admin.pengaduan.index', ['tingkat_keparahan' => 'berat']) }}" class="badge badge-berat" style="text-decoration: none;">
                            Prioritas Berat ({{ $beratCount }}) &rarr;
                        </a>
                    @endif
                </div>

                @php
                    $severityBars = [
                        ['key' => 'ringan', 'label' => 'Ringan', 'count' => $ringanCount, 'color' => '#10B981'],
                        ['key' => 'sedang', 'label' => 'Sedang', 'count' => $sedangCount, 'color' => '#F59E0B'],
                        ['key' => 'berat', 'label' => 'Berat', 'count' => $beratCount, 'color' => '#DC2626'],
                    ];
                @endphp

                <div style="display: grid; gap: 0.75rem; margin-bottom: 1.15rem;">
                    @foreach ($severityBars as $bar)
                        @php
                            $pct = ($ringanCount + $sedangCount + $beratCount) > 0
                                ? round(($bar['count'] / $keparahanTotal) * 100)
                                : 0;
                        @endphp
                        <a href="{{ route('admin.pengaduan.index', ['tingkat_keparahan' => $bar['key']]) }}" style="text-decoration: none; color: inherit; display: block;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.84rem; margin-bottom: 0.25rem;">
                                <strong>{{ $bar['label'] }}</strong>
                                <span class="tabular" style="color: #52635A;">{{ $bar['count'] }} laporan ({{ $pct }}%)</span>
                            </div>
                            <div style="height: 9px; background: #E3EAE6; border-radius: 9999px; overflow: hidden;">
                                <div style="height: 100%; width: {{ $pct }}%; background: {{ $bar['color'] }}; border-radius: 9999px;"></div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div style="padding-top: 0.9rem; border-top: 1px solid #E3EAE6;">
                <div style="font-size: 0.76rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748B; margin-bottom: 0.55rem;">
                    Antrean &amp; Aging Verifikasi
                </div>
                <div class="summary-pills" style="margin-bottom: 0;">
                    <span class="pill"><span class="pill-dot gold"></span> Antrean RT: {{ $antreanRt }}</span>
                    <span class="pill"><span class="pill-dot gold"></span> Antrean Kadus: {{ $antreanKadus }}</span>
                    <span class="pill"><span class="pill-dot emerald"></span> Penanganan Kades: {{ $antreanKades }}</span>
                    <span class="pill"><span class="pill-dot {{ $mengendapLebih48Jam > 0 ? 'danger' : 'emerald' }}"></span> Mengendap &gt; 48 Jam: {{ $mengendapLebih48Jam }}</span>
                    <span class="pill"><span class="pill-dot"></span> Rata-rata Umur Antrean: {{ $rataRataHariAntrean }} hari</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 3: 2 Kolom --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.25rem;">
        {{-- Kiri: Line/Area Chart Tren Pengaduan (6 Bulan Terakhir) --}}
        <div class="card" style="margin-bottom: 0; position: relative;">
            <div class="flex-between" style="margin-bottom: 0.75rem;">
                <h2 style="margin: 0;">Tren Pengaduan (6 Bulan Terakhir)</h2>
                @if ($trendDelta > 0)
                    <span class="badge badge-diterima">+{{ $trendDelta }} vs bulan lalu</span>
                @elseif ($trendDelta < 0)
                    <span class="badge badge-selesai">{{ $trendDelta }} vs bulan lalu</span>
                @else
                    <span class="badge">Sama dengan bulan lalu</span>
                @endif
            </div>

            <div id="trend-tooltip" class="chart-tooltip"></div>

            <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" style="width: 100%; height: auto; display: block; overflow: visible;">
                <defs>
                    <linearGradient id="trendFill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.28" />
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.02" />
                    </linearGradient>
                </defs>

                @for ($g = 0; $g <= 3; $g++)
                    @php
                        $gy = $padT + ($g / 3) * $plotH;
                        $yVal = round($maxTrend - ($g / 3) * $maxTrend);
                    @endphp
                    <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="#E3EAE6" stroke-dasharray="3 3" />
                    <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="10" fill="#64748B">{{ $yVal }}</text>
                @endfor

                <polygon points="{{ $areaStr }}" fill="url(#trendFill)" />
                <polyline points="{{ $polylineStr }}" fill="none" stroke="#059669" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" />

                @foreach ($points as $pt)
                    <circle
                        class="trend-pt"
                        cx="{{ $pt['x'] }}"
                        cy="{{ $pt['y'] }}"
                        r="5"
                        fill="#0F5132"
                        stroke="#FFFFFF"
                        stroke-width="2"
                        data-tip="{{ $pt['label'] }}: {{ $pt['count'] }} laporan"
                        style="cursor: pointer;"
                    >
                        <title>{{ $pt['label'] }}: {{ $pt['count'] }} laporan</title>
                    </circle>
                    <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 10 }}" text-anchor="middle" font-size="10" font-weight="700" fill="#0F5132">{{ $pt['count'] }}</text>
                    <text x="{{ $pt['x'] }}" y="{{ $svgH - 10 }}" text-anchor="middle" font-size="10" fill="#64748B">{{ $pt['label'] }}</text>
                @endforeach
            </svg>
        </div>

        {{-- Kanan: Tabel Pengaduan Terbaru --}}
        <div class="card card-flush" style="margin-bottom: 0;">
            <div class="card-header">
                <h2>Pengaduan Terbaru</h2>
                <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-primary btn-sm">Lihat Semua &rarr;</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="nowrap">Kode Tiket</th>
                            <th>Wilayah/RT</th>
                            <th>Jenis Fasilitas</th>
                            <th>Keparahan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPengaduans as $idx => $item)
                            <tr>
                                <td class="tabular">{{ $idx + 1 }}</td>
                                <td class="nowrap"><code>{{ $item->kode_tiket }}</code></td>
                                <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                                <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                                <td><span class="badge badge-{{ $item->tingkat_keparahan }}">{{ $item->keparahanLabel() }}</span></td>
                                <td class="tabular nowrap">{{ $item->created_at->format('d/m/Y') }}</td>
                                <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                                <td><a href="{{ route('admin.pengaduan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">Belum ada pengaduan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        function bindTooltip(selector, tooltipId) {
            const tooltip = document.getElementById(tooltipId);
            if (!tooltip) return;
            const parent = tooltip.parentElement;

            document.querySelectorAll(selector).forEach(function (el) {
                el.addEventListener('mouseenter', function (e) {
                    tooltip.textContent = el.getAttribute('data-tip') || '';
                    tooltip.style.display = 'block';
                });
                el.addEventListener('mousemove', function (e) {
                    const rect = parent.getBoundingClientRect();
                    tooltip.style.left = (e.clientX - rect.left + 10) + 'px';
                    tooltip.style.top = (e.clientY - rect.top - 28) + 'px';
                });
                el.addEventListener('mouseleave', function () {
                    tooltip.style.display = 'none';
                });
            });
        }

        bindTooltip('.donut-seg', 'donut-tooltip');
        bindTooltip('.trend-pt', 'trend-tooltip');
    })();
</script>
@endpush
