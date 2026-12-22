<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pengaduan::with(['jenisFasilitas', 'fasilitas', 'rt.dusun'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $pengaduans = $query->paginate(15)->withQueryString();

        return view('admin.pengaduan.index', compact('pengaduans'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        $pengaduan->load(['jenisFasilitas', 'fasilitas', 'rt.dusun', 'logVerifikasis.user']);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }
}
