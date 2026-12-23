<?php

namespace App\Http\Controllers\Rt;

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
            ->where('rt_id', $user->rt_id)
            ->whereIn('status', ['diterima', 'verifikasi_rt'])
            ->latest()
            ->paginate(15);

        $riwayat = Pengaduan::with(['jenisFasilitas', 'rt.dusun', 'logVerifikasis'])
            ->where('rt_id', $user->rt_id)
            ->where(function ($q): void {
                $q->whereNotIn('status', ['diterima', 'verifikasi_rt'])
                    ->orWhereHas('logVerifikasis', fn ($l) => $l->where('role_verifikator', 'rt'));
            })
            ->latest('updated_at')
            ->paginate(15, ['*'], 'riwayat_page')
            ->withQueryString();

        return view('rt.verifikasi.index', compact('pengaduans', 'riwayat'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        Gate::authorize('viewAsRt', $pengaduan);

        $pengaduan->load(['jenisFasilitas', 'fasilitas', 'rt.dusun', 'logVerifikasis.user']);

        return view('rt.verifikasi.show', compact('pengaduan'));
    }

    public function proses(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        Gate::authorize('verifyAsRt', $pengaduan);

        $validated = $request->validate([
            'aksi' => ['required', Rule::in(['setujui', 'tolak'])],
            'catatan' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $nextStatus = $validated['aksi'] === 'setujui' ? 'verifikasi_kadus' : 'ditolak';

        DB::transaction(function () use ($pengaduan, $request, $validated, $nextStatus): void {
            $pengaduan->update(['status' => $nextStatus]);

            LogVerifikasi::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => $request->user()->id,
                'role_verifikator' => 'rt',
                'aksi' => $validated['aksi'],
                'catatan' => $validated['catatan'],
            ]);
        });

        $pesan = $validated['aksi'] === 'setujui'
            ? 'Pengaduan disetujui RT dan diteruskan ke Kepala Dusun.'
            : 'Pengaduan ditolak oleh RT.';

        return redirect()
            ->route('rt.verifikasi.index')
            ->with('success', $pesan);
    }
}
