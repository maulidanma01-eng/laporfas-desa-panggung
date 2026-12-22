<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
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
        return $this->renderStub($request, 'Dashboard Ketua RT');
    }

    public function kadus(Request $request): View
    {
        return $this->renderStub($request, 'Dashboard Kepala Dusun');
    }

    public function kades(Request $request): View
    {
        return $this->renderStub($request, 'Dashboard Kepala Desa');
    }

    public function admin(Request $request): View
    {
        return $this->renderStub($request, 'Dashboard Admin');
    }

    private function renderStub(Request $request, string $title): View
    {
        return view('dashboard.stub', [
            'title' => $title,
            'user' => $request->user(),
        ]);
    }
}
