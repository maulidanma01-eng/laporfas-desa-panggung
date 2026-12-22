<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\JenisFasilitas;
use App\Models\Pengaduan;
use App\Models\Rt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $pengaduans = Pengaduan::with(['jenisFasilitas', 'fasilitas', 'rt.dusun'])
            ->ownedByWarga($request->user())
            ->latest()
            ->paginate(10);

        return view('warga.pengaduan.index', compact('pengaduans'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $jenisList = JenisFasilitas::orderBy('nama_jenis')->get();

        $rtQuery = Rt::with('dusun')->orderBy('dusun_id')->orderBy('nomor_rt');
        $fasilitasQuery = Fasilitas::with('jenisFasilitas')->orderBy('nama_fasilitas');

        if ($user->rt_id) {
            $rtQuery->where('id', $user->rt_id);
            $fasilitasQuery->where('rt_id', $user->rt_id);
        }

        $rtList = $rtQuery->get();
        $fasilitasList = $fasilitasQuery->get();

        return view('warga.pengaduan.create', compact('user', 'jenisList', 'rtList', 'fasilitasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rtRules = ['required', 'exists:rts,id'];
        if ($user->rt_id) {
            $rtRules[] = Rule::in([$user->rt_id]);
        }

        $validated = $request->validate([
            'nama_pelapor' => ['required', 'string', 'max:150'],
            'alamat_pelapor' => ['required', 'string', 'max:255'],
            'no_hp_pelapor' => ['required', 'string', 'max:30'],
            'rt_id' => $rtRules,
            'jenis_fasilitas_id' => ['required', 'exists:jenis_fasilitas,id'],
            'fasilitas_id' => ['nullable', 'exists:fasilitas,id'],
            'tingkat_keparahan' => ['required', Rule::in(['ringan', 'sedang', 'berat'])],
            'deskripsi' => ['required', 'string', 'min:10', 'max:2000'],
            'foto_kerusakan' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $fotoPath = $request->file('foto_kerusakan')->store('pengaduan', 'public');

        $pengaduan = Pengaduan::create([
            'kode_tiket' => Pengaduan::generateKodeTiket(),
            'user_id' => $user->id,
            'nama_pelapor' => $validated['nama_pelapor'],
            'alamat_pelapor' => $validated['alamat_pelapor'],
            'no_hp_pelapor' => $validated['no_hp_pelapor'],
            'rt_id' => $validated['rt_id'],
            'jenis_fasilitas_id' => $validated['jenis_fasilitas_id'],
            'fasilitas_id' => $validated['fasilitas_id'] ?? null,
            'tingkat_keparahan' => $validated['tingkat_keparahan'],
            'deskripsi' => $validated['deskripsi'],
            'foto_kerusakan' => $fotoPath,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => 'diterima',
        ]);

        return redirect()
            ->route('warga.pengaduan.show', $pengaduan)
            ->with('success', "Pengaduan berhasil dikirim dengan kode tiket {$pengaduan->kode_tiket}.");
    }

    public function show(Request $request, Pengaduan $pengaduan): View
    {
        $user = $request->user();

        if ($pengaduan->user_id !== $user->id || ($user->rt_id && $pengaduan->rt_id !== $user->rt_id)) {
            abort(403, 'Anda tidak berhak melihat laporan ini.');
        }

        $pengaduan->load(['jenisFasilitas', 'fasilitas', 'rt.dusun', 'logVerifikasis.user']);

        return view('warga.pengaduan.show', compact('pengaduan'));
    }
}
