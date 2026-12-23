<?php

namespace App\Http\Controllers\Kades;

use App\Http\Controllers\Controller;
use App\Models\LogVerifikasi;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenangananController extends Controller
{
    public function index(): View
    {
        $pengaduans = Pengaduan::with(['jenisFasilitas', 'fasilitas', 'rt.dusun'])
            ->whereIn('status', ['terverifikasi', 'diproses'])
            ->latest()
            ->paginate(15);

        $riwayat = Pengaduan::with(['jenisFasilitas', 'rt.dusun', 'logVerifikasis'])
            ->where(function ($q): void {
                $q->where('status', 'selesai')
                    ->orWhere(function ($sub): void {
                        $sub->whereNotIn('status', ['terverifikasi', 'diproses'])
                            ->whereHas('logVerifikasis', fn ($l) => $l->where('role_verifikator', 'kades'));
                    });
            })
            ->latest('updated_at')
            ->paginate(15, ['*'], 'riwayat_page')
            ->withQueryString();

        return view('kades.penanganan.index', compact('pengaduans', 'riwayat'));
    }

    public function monitoring(Request $request): View
    {
        $query = Pengaduan::with(['jenisFasilitas', 'fasilitas', 'rt.dusun'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $pengaduans = $query->paginate(15)->withQueryString();

        return view('kades.penanganan.monitoring', compact('pengaduans'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        $pengaduan->load(['jenisFasilitas', 'fasilitas', 'rt.dusun', 'logVerifikasis.user']);

        return view('kades.penanganan.show', compact('pengaduan'));
    }

    public function proses(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        Gate::authorize('handleAsKades', $pengaduan);

        $allowedAction = $pengaduan->status === 'terverifikasi' ? 'proses' : 'selesai';

        $validated = $request->validate([
            'aksi' => ['required', Rule::in([$allowedAction])],
            'catatan' => ['required', 'string', 'min:3', 'max:1000'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $fotoBuktiPath = null;
        if ($allowedAction === 'selesai' && $request->hasFile('foto_bukti')) {
            $fotoBuktiPath = $request->file('foto_bukti')->store('bukti-penanganan', 'public');
        }

        $nextStatus = $allowedAction === 'proses' ? 'diproses' : 'selesai';

        DB::transaction(function () use ($pengaduan, $request, $validated, $allowedAction, $nextStatus, $fotoBuktiPath): void {
            $pengaduan->update(['status' => $nextStatus]);

            LogVerifikasi::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => $request->user()->id,
                'role_verifikator' => 'kades',
                'aksi' => $allowedAction,
                'catatan' => $validated['catatan'],
                'foto_bukti' => $fotoBuktiPath,
            ]);
        });

        $pesan = $allowedAction === 'proses'
            ? 'Pengaduan ditandai sedang dalam proses penanganan.'
            : 'Pengaduan telah selesai ditangani.';

        return redirect()
            ->route('kades.penanganan.show', $pengaduan)
            ->with('success', $pesan);
    }
}
