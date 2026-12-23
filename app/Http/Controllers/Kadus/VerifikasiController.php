<?php

namespace App\Http\Controllers\Kadus;

use App\Http\Controllers\Controller;
use App\Models\LogVerifikasi;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $pengaduans = Pengaduan::with(['jenisFasilitas', 'fasilitas', 'rt.dusun'])
            ->whereHas('rt', fn ($q) => $q->where('dusun_id', $user->dusun_id))
            ->where('status', 'verifikasi_kadus')
            ->latest()
            ->paginate(15);

        $riwayat = Pengaduan::with(['jenisFasilitas', 'rt.dusun', 'logVerifikasis'])
            ->whereHas('rt', fn ($q) => $q->where('dusun_id', $user->dusun_id))
            ->where(function ($q): void {
                $q->whereIn('status', ['terverifikasi', 'diproses', 'selesai'])
                    ->orWhereHas('logVerifikasis', fn ($l) => $l->where('role_verifikator', 'kadus'));
            })
            ->latest('updated_at')
            ->paginate(15, ['*'], 'riwayat_page')
            ->withQueryString();

        return view('kadus.verifikasi.index', compact('pengaduans', 'riwayat'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        Gate::authorize('viewAsKadus', $pengaduan);

        $pengaduan->load(['jenisFasilitas', 'fasilitas', 'rt.dusun', 'logVerifikasis.user']);

        return view('kadus.verifikasi.show', compact('pengaduan'));
    }

    public function proses(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        Gate::authorize('verifyAsKadus', $pengaduan);

        $validated = $request->validate([
            'aksi' => ['required', Rule::in(['setujui', 'tolak'])],
            'catatan' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $nextStatus = $validated['aksi'] === 'setujui' ? 'terverifikasi' : 'ditolak';

        DB::transaction(function () use ($pengaduan, $request, $validated, $nextStatus): void {
            $pengaduan->update(['status' => $nextStatus]);

            LogVerifikasi::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => $request->user()->id,
                'role_verifikator' => 'kadus',
                'aksi' => $validated['aksi'],
                'catatan' => $validated['catatan'],
            ]);
        });

        $pesan = $validated['aksi'] === 'setujui'
            ? 'Pengaduan terverifikasi dan diteruskan ke Kepala Desa.'
            : 'Pengaduan ditolak oleh Kepala Dusun.';

        return redirect()
            ->route('kadus.verifikasi.index')
            ->with('success', $pesan);
    }
}
