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
    public function index(Request $request): View
    {
        $activeStatuses = ['diterima', 'verifikasi_rt', 'verifikasi_kadus', 'terverifikasi', 'diproses'];

        $dusuns = Dusun::withCount(['rts', 'users'])->orderBy('kode_dusun')->get();
        $activeByDusun = Pengaduan::query()
            ->join('rts', 'pengaduans.rt_id', '=', 'rts.id')
            ->whereIn('pengaduans.status', $activeStatuses)
            ->selectRaw('rts.dusun_id, count(*) as total')
            ->groupBy('rts.dusun_id')
            ->pluck('total', 'rts.dusun_id');

        $dusuns->each(function (Dusun $dusun) use ($activeByDusun): void {
            $dusun->setAttribute('pengaduan_aktif_count', (int) ($activeByDusun[$dusun->id] ?? 0));
        });

        $rtQuery = Rt::with('dusun')
            ->withCount([
                'users',
                'fasilitas',
                'users as rt_accounts_count' => fn ($q) => $q->where('role', 'rt'),
            ])
            ->orderBy('dusun_id')
            ->orderBy('nomor_rt');

        if ($request->filled('dusun_id')) {
            $rtQuery->where('dusun_id', $request->integer('dusun_id'));
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $rtQuery->where(function ($sub) use ($q): void {
                $sub->where('nomor_rt', 'like', "%{$q}%")
                    ->orWhere('nama_ketua_rt', 'like', "%{$q}%");
            });
        }

        $rts = $rtQuery->get();
        $pengaduanByRt = Pengaduan::query()
            ->selectRaw('rt_id, count(*) as total')
            ->groupBy('rt_id')
            ->pluck('total', 'rt_id');

        $rts->each(function (Rt $rt) use ($pengaduanByRt): void {
            $rt->setAttribute('pengaduans_count', (int) ($pengaduanByRt[$rt->id] ?? 0));
        });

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
