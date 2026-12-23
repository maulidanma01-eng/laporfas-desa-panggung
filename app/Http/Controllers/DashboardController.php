<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function warga(Request $request): View
    {
        $user = $request->user();
        $baseQuery = Pengaduan::ownedByWarga($user);

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'menunggu' => (clone $baseQuery)->whereIn('status', ['diterima', 'verifikasi_rt', 'verifikasi_kadus', 'terverifikasi'])->count(),
            'diproses' => (clone $baseQuery)->where('status', 'diproses')->count(),
            'selesai' => (clone $baseQuery)->where('status', 'selesai')->count(),
            'ditolak' => (clone $baseQuery)->where('status', 'ditolak')->count(),
        ];

        $recentPengaduans = (clone $baseQuery)
            ->with(['jenisFasilitas', 'rt.dusun'])
            ->latest()
            ->limit(5)
            ->get();

        return view('warga.dashboard', [
            'title' => 'Beranda Warga',
            'user' => $user,
            'summary' => $summary,
            'recentPengaduans' => $recentPengaduans,
        ]);
    }

    public function rt(Request $request): View
    {
        $user = $request->user();
        $baseQuery = Pengaduan::where('rt_id', $user->rt_id);

        return view('rt.dashboard', [
            'title' => 'Dashboard Ketua RT',
            'user' => $user,
            'antreanCount' => (clone $baseQuery)->whereIn('status', ['diterima', 'verifikasi_rt'])->count(),
            'diteruskanCount' => (clone $baseQuery)->whereNotIn('status', ['diterima', 'verifikasi_rt', 'ditolak'])->count(),
            'ditolakCount' => (clone $baseQuery)->where('status', 'ditolak')->count(),
            'antreanTerbaru' => (clone $baseQuery)->with(['jenisFasilitas', 'rt.dusun'])
                ->whereIn('status', ['diterima', 'verifikasi_rt'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function kadus(Request $request): View
    {
        $user = $request->user();
        $baseQuery = Pengaduan::whereHas('rt', fn ($q) => $q->where('dusun_id', $user->dusun_id));

        return view('kadus.dashboard', [
            'title' => 'Dashboard Kepala Dusun',
            'user' => $user,
            'antreanCount' => (clone $baseQuery)->where('status', 'verifikasi_kadus')->count(),
            'terverifikasiCount' => (clone $baseQuery)->whereIn('status', ['terverifikasi', 'diproses', 'selesai'])->count(),
            'ditolakCount' => (clone $baseQuery)->where('status', 'ditolak')->count(),
            'antreanTerbaru' => (clone $baseQuery)->with(['jenisFasilitas', 'rt.dusun'])
                ->where('status', 'verifikasi_kadus')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function kades(Request $request): View
    {
        $user = $request->user();

        return view('kades.dashboard', [
            'title' => 'Dashboard Kepala Desa',
            'user' => $user,
            'terverifikasiCount' => Pengaduan::where('status', 'terverifikasi')->count(),
            'diprosesCount' => Pengaduan::where('status', 'diproses')->count(),
            'selesaiCount' => Pengaduan::where('status', 'selesai')->count(),
            'antreanTerbaru' => Pengaduan::with(['jenisFasilitas', 'rt.dusun'])
                ->whereIn('status', ['terverifikasi', 'diproses'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function admin(Request $request): View
    {
        $periode = $request->string('periode', 'all')->toString();
        if (! in_array($periode, ['all', '30d', '6m'], true)) {
            $periode = 'all';
        }

        $baseQuery = Pengaduan::query();
        if ($periode === '30d') {
            $baseQuery->where('created_at', '>=', now()->subDays(30));
        } elseif ($periode === '6m') {
            $baseQuery->where('created_at', '>=', now()->subMonths(6));
        }

        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $keparahanCounts = (clone $baseQuery)
            ->selectRaw('tingkat_keparahan, count(*) as total')
            ->groupBy('tingkat_keparahan')
            ->pluck('total', 'tingkat_keparahan');

        $totalPengaduan = (clone $baseQuery)->count();
        $terverifikasiDiproses = (int) ($statusCounts['terverifikasi'] ?? 0) + (int) ($statusCounts['diproses'] ?? 0);
        $selesaiCount = (int) ($statusCounts['selesai'] ?? 0);

        $terverifikasiDiprosesPct = $totalPengaduan > 0 ? round(($terverifikasiDiproses / $totalPengaduan) * 100, 1) : 0;
        $selesaiPct = $totalPengaduan > 0 ? round(($selesaiCount / $totalPengaduan) * 100, 1) : 0;

        $pendingStatuses = ['diterima', 'verifikasi_rt', 'verifikasi_kadus', 'terverifikasi', 'diproses'];
        $agingQuery = (clone $baseQuery)->whereIn('status', $pendingStatuses);
        $mengendapLebih48Jam = (clone $agingQuery)->where('created_at', '<=', now()->subHours(48))->count();
        $pendingItems = (clone $agingQuery)->get(['id', 'created_at']);
        $rataRataHariAntrean = $pendingItems->isNotEmpty()
            ? round($pendingItems->avg(fn (Pengaduan $item) => $item->created_at->diffInHours(now()) / 24), 1)
            : 0.0;

        $startMonth = now()->startOfMonth()->subMonths(5);
        $groupedByMonth = (clone $baseQuery)
            ->where('created_at', '>=', $startMonth)
            ->get(['id', 'created_at'])
            ->groupBy(fn (Pengaduan $item) => $item->created_at->format('Y-m'));

        $monthlyTrend = [];
        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $key = $month->format('Y-m');
            $monthlyTrend[] = [
                'label' => $month->translatedFormat('M Y'),
                'count' => isset($groupedByMonth[$key]) ? $groupedByMonth[$key]->count() : 0,
            ];
        }

        $bulanIniCount = $monthlyTrend[5]['count'] ?? 0;
        $bulanLaluCount = $monthlyTrend[4]['count'] ?? 0;
        $trendDelta = $bulanIniCount - $bulanLaluCount;

        $recentPengaduans = (clone $baseQuery)
            ->with(['jenisFasilitas', 'rt.dusun'])
            ->latest()
            ->limit(5)
            ->get();

        $periodeLabels = [
            'all' => 'Semua Periode',
            '30d' => '30 Hari Terakhir',
            '6m' => '6 Bulan Terakhir',
        ];

        return view('admin.dashboard', [
            'title' => 'Dashboard',
            'user' => $request->user(),
            'periode' => $periode,
            'periodeLabel' => $periodeLabels[$periode],
            'totalFasilitas' => Fasilitas::count(),
            'totalPengaduan' => $totalPengaduan,
            'terverifikasiDiproses' => $terverifikasiDiproses,
            'terverifikasiDiprosesPct' => $terverifikasiDiprosesPct,
            'selesaiCount' => $selesaiCount,
            'selesaiPct' => $selesaiPct,
            'statusCounts' => $statusCounts,
            'keparahanCounts' => $keparahanCounts,
            'antreanRt' => (int) ($statusCounts['diterima'] ?? 0) + (int) ($statusCounts['verifikasi_rt'] ?? 0),
            'antreanKadus' => (int) ($statusCounts['verifikasi_kadus'] ?? 0),
            'antreanKades' => $terverifikasiDiproses,
            'mengendapLebih48Jam' => $mengendapLebih48Jam,
            'rataRataHariAntrean' => $rataRataHariAntrean,
            'monthlyTrend' => $monthlyTrend,
            'trendDelta' => $trendDelta,
            'recentPengaduans' => $recentPengaduans,
        ]);
    }
}
