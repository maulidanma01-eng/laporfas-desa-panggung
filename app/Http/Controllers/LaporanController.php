<?php

namespace App\Http\Controllers;

use App\Models\Dusun;
use App\Models\JenisFasilitas;
use App\Models\Pengaduan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $pengaduans = $this->filteredQuery($request)->paginate(20)->withQueryString();
        $jenisList = JenisFasilitas::orderBy('nama_jenis')->get();
        $dusunList = Dusun::orderBy('nama_dusun')->get();

        return view('laporan.index', compact('pengaduans', 'jenisList', 'dusunList'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)->get();
        $filename = 'laporan_pengaduan_desa_panggung_' . now()->format('Ymd_His') . '.csv';

        return response()->stream(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Tiket',
                'Tanggal Lapor',
                'Nama Pelapor',
                'No HP',
                'Dusun',
                'RT',
                'Jenis Fasilitas',
                'Fasilitas Terdaftar',
                'Tingkat Keparahan',
                'Status',
                'Latitude',
                'Longitude',
                'Deskripsi',
            ]);

            foreach ($rows as $item) {
                fputcsv($handle, [
                    $item->kode_tiket,
                    $item->created_at?->format('Y-m-d H:i:s'),
                    $item->nama_pelapor,
                    $item->no_hp_pelapor,
                    $item->rt?->dusun?->nama_dusun ?? '-',
                    $item->rt?->nomor_rt ?? '-',
                    $item->jenisFasilitas?->nama_jenis ?? '-',
                    $item->fasilitas?->nama_fasilitas ?? '-',
                    $item->keparahanLabel(),
                    $item->statusLabel(),
                    $item->latitude,
                    $item->longitude,
                    $item->deskripsi,
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function cetak(Request $request): View
    {
        $pengaduans = $this->filteredQuery($request)->get();

        return view('laporan.cetak', [
            'pengaduans' => $pengaduans,
            'filters' => $request->only(['jenis_fasilitas_id', 'dusun_id', 'status', 'tanggal_mulai', 'tanggal_selesai']),
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Pengaduan::with(['jenisFasilitas', 'fasilitas', 'rt.dusun'])->latest();

        if ($request->filled('jenis_fasilitas_id')) {
            $query->where('jenis_fasilitas_id', $request->integer('jenis_fasilitas_id'));
        }

        if ($request->filled('dusun_id')) {
            $dusunId = $request->integer('dusun_id');
            $query->whereHas('rt', fn (Builder $q) => $q->where('dusun_id', $dusunId));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->date('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->date('tanggal_selesai'));
        }

        return $query;
    }
}
