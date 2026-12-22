<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dusun;
use App\Models\Pengaduan;
use App\Models\Rt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WilayahController extends Controller
{
    public function index(): View
    {
        $dusuns = Dusun::withCount(['rts', 'users'])->orderBy('kode_dusun')->get();
        $rts = Rt::with('dusun')->withCount(['users', 'fasilitas'])->orderBy('dusun_id')->orderBy('nomor_rt')->get();

        return view('admin.wilayah.index', compact('dusuns', 'rts'));
    }

    public function createDusun(): View
    {
        return view('admin.wilayah.dusun_form', ['dusun' => new Dusun()]);
    }

    public function storeDusun(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_dusun' => ['required', 'string', 'max:30', 'unique:dusuns,kode_dusun'],
            'nama_dusun' => ['required', 'string', 'max:120'],
        ]);

        Dusun::create($validated);

        return redirect()->route('admin.wilayah.index')->with('success', 'Data dusun berhasil ditambahkan.');
    }

    public function editDusun(Dusun $dusun): View
    {
        return view('admin.wilayah.dusun_form', compact('dusun'));
    }

    public function updateDusun(Request $request, Dusun $dusun): RedirectResponse
    {
        $validated = $request->validate([
            'kode_dusun' => ['required', 'string', 'max:30', Rule::unique('dusuns', 'kode_dusun')->ignore($dusun->id)],
            'nama_dusun' => ['required', 'string', 'max:120'],
        ]);

        $dusun->update($validated);

        return redirect()->route('admin.wilayah.index')->with('success', 'Data dusun berhasil diperbarui.');
    }

    public function destroyDusun(Dusun $dusun): RedirectResponse
    {
        if ($dusun->rts()->exists() || $dusun->users()->exists()) {
            return back()->with('error', 'Dusun tidak dapat dihapus karena masih memiliki data RT atau pengguna.');
        }

        $dusun->delete();

        return redirect()->route('admin.wilayah.index')->with('success', 'Data dusun berhasil dihapus.');
    }

    public function createRt(): View
    {
        $dusuns = Dusun::orderBy('nama_dusun')->get();

        return view('admin.wilayah.rt_form', ['rt' => new Rt(), 'dusuns' => $dusuns]);
    }

    public function storeRt(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dusun_id' => ['required', 'exists:dusuns,id'],
            'nomor_rt' => ['required', 'string', 'max:10'],
            'nama_ketua_rt' => ['required', 'string', 'max:120'],
        ]);

        Rt::create($validated);

        return redirect()->route('admin.wilayah.index')->with('success', 'Data RT berhasil ditambahkan.');
    }

    public function editRt(Rt $rt): View
    {
        $dusuns = Dusun::orderBy('nama_dusun')->get();

        return view('admin.wilayah.rt_form', compact('rt', 'dusuns'));
    }

    public function updateRt(Request $request, Rt $rt): RedirectResponse
    {
        $validated = $request->validate([
            'dusun_id' => ['required', 'exists:dusuns,id'],
            'nomor_rt' => ['required', 'string', 'max:10'],
            'nama_ketua_rt' => ['required', 'string', 'max:120'],
        ]);

        $rt->update($validated);

        return redirect()->route('admin.wilayah.index')->with('success', 'Data RT berhasil diperbarui.');
    }

    public function destroyRt(Rt $rt): RedirectResponse
    {
        $hasPengaduan = Pengaduan::where('rt_id', $rt->id)->exists();

        if ($rt->users()->exists() || $rt->fasilitas()->exists() || $hasPengaduan) {
            return back()->with('error', 'RT tidak dapat dihapus karena masih digunakan oleh pengguna, fasilitas, atau pengaduan.');
        }

        $rt->delete();

        return redirect()->route('admin.wilayah.index')->with('success', 'Data RT berhasil dihapus.');
    }
}
