<?php

namespace App\Http\Controllers;

use App\Models\Dusun;
use App\Models\Fasilitas;
use App\Models\JenisFasilitas;
use App\Models\Pengaduan;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PetaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $fasilitasQuery = Fasilitas::with(['jenisFasilitas', 'rt.dusun'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        $pengaduanQuery = Pengaduan::with(['jenisFasilitas', 'rt.dusun']);

        if ($user->role === 'rt' && $user->rt_id) {
            $fasilitasQuery->where('rt_id', $user->rt_id);
            $pengaduanQuery->where('rt_id', $user->rt_id);
        } elseif ($user->role === 'kadus' && $user->dusun_id) {
            $fasilitasQuery->whereHas('rt', fn ($q) => $q->where('dusun_id', $user->dusun_id));
            $pengaduanQuery->whereHas('rt', fn ($q) => $q->where('dusun_id', $user->dusun_id));
        }

        $fasilitasMarkers = $fasilitasQuery->get()->map(function (Fasilitas $item): array {
            return [
                'id' => $item->id,
                'kode_fasilitas' => $item->kode_fasilitas,
                'nama_fasilitas' => $item->nama_fasilitas,
                'jenis_fasilitas_id' => $item->jenis_fasilitas_id,
                'nama_jenis' => $item->jenisFasilitas->nama_jenis ?? '-',
                'warna_marker' => $item->jenisFasilitas->warna_marker ?? '#0f766e',
                'ikon_marker' => $item->jenisFasilitas->ikon_marker ?? 'map-pin',
                'rt_id' => $item->rt_id,
                'dusun_id' => $item->rt?->dusun_id,
                'wilayah' => ($item->rt?->dusun?->nama_dusun ?? '-') . ' / RT ' . ($item->rt?->nomor_rt ?? '-'),
                'kondisi_awal' => $item->kondisi_awal,
                'alamat_lokasi' => $item->alamat_lokasi,
                'latitude' => (float) $item->latitude,
                'longitude' => (float) $item->longitude,
            ];
        })->values();

        $pengaduanMarkers = $pengaduanQuery->latest()->get()->map(function (Pengaduan $item): array {
            return [
                'id' => $item->id,
                'kode_tiket' => $item->kode_tiket,
                'jenis_fasilitas_id' => $item->jenis_fasilitas_id,
                'nama_jenis' => $item->jenisFasilitas->nama_jenis ?? '-',
                'status' => $item->status,
                'status_label' => $item->statusLabel(),
                'rt_id' => $item->rt_id,
                'dusun_id' => $item->rt?->dusun_id,
                'wilayah' => ($item->rt?->dusun?->nama_dusun ?? '-') . ' / RT ' . ($item->rt?->nomor_rt ?? '-'),
                'ringkasan' => Str::limit($item->deskripsi, 90),
                'foto_url' => $item->foto_kerusakan ? asset('storage/' . $item->foto_kerusakan) : null,
                'latitude' => (float) $item->latitude,
                'longitude' => (float) $item->longitude,
            ];
        })->values();

        return view('peta.index', [
            'fasilitasMarkers' => $fasilitasMarkers,
            'pengaduanMarkers' => $pengaduanMarkers,
            'jenisList' => JenisFasilitas::orderBy('nama_jenis')->get(),
            'dusunList' => Dusun::orderBy('nama_dusun')->get(),
            'rtList' => Rt::with('dusun')->orderBy('dusun_id')->orderBy('nomor_rt')->get(),
            'statusLabels' => Pengaduan::STATUS_LABELS,
        ]);
    }
}
