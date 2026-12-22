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
        $statusCounts = Pengaduan::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $keparahanCounts = Pengaduan::selectRaw('tingkat_keparahan, count(*) as total')
            ->groupBy('tingkat_keparahan')
            ->pluck('total', 'tingkat_keparahan');

        return view('admin.dashboard', [
            'title' => 'Dashboard Admin',
            'user' => $request->user(),
            'totalFasilitas' => Fasilitas::count(),
            'totalPengaduan' => Pengaduan::count(),
            'totalPengguna' => User::count(),
            'statusCounts' => $statusCounts,
            'keparahanCounts' => $keparahanCounts,
            'antreanRt' => (int) ($statusCounts['diterima'] ?? 0) + (int) ($statusCounts['verifikasi_rt'] ?? 0),
            'antreanKadus' => (int) ($statusCounts['verifikasi_kadus'] ?? 0),
            'antreanKades' => (int) ($statusCounts['terverifikasi'] ?? 0) + (int) ($statusCounts['diproses'] ?? 0),
        ]);
    }
}
