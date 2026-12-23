<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dusun;
use App\Models\JenisFasilitas;
use App\Models\Pengaduan;
use App\Models\Rt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pengaduan::with(['jenisFasilitas', 'fasilitas', 'rt.dusun'])->latest();

        if ($request->filled('jenis_fasilitas_id')) {
            $query->where('jenis_fasilitas_id', $request->integer('jenis_fasilitas_id'));
        }

        if ($request->filled('dusun_id')) {
            $dusunId = $request->integer('dusun_id');
            $query->whereHas('rt', fn (Builder $q) => $q->where('dusun_id', $dusunId));
        }

        if ($request->filled('rt_id')) {
            $query->where('rt_id', $request->integer('rt_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('tingkat_keparahan')) {
            $query->where('tingkat_keparahan', $request->string('tingkat_keparahan'));
        }

        $pengaduans = $query->paginate(15)->withQueryString();
        $jenisList = JenisFasilitas::orderBy('nama_jenis')->get();
        $dusunList = Dusun::orderBy('nama_dusun')->get();
        $rtList = Rt::with('dusun')->orderBy('dusun_id')->orderBy('nomor_rt')->get();

        return view('admin.pengaduan.index', compact('pengaduans', 'jenisList', 'dusunList', 'rtList'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        $pengaduan->load(['jenisFasilitas', 'fasilitas', 'rt.dusun', 'logVerifikasis.user']);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }
}
