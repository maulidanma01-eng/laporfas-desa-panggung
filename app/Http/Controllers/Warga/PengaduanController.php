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

        $rtList = Rt::with('dusun')
            ->orderBy('dusun_id')
            ->orderBy('nomor_rt')
            ->get();
        $fasilitasList = Fasilitas::with(['jenisFasilitas', 'rt.dusun'])
            ->orderBy('nama_fasilitas')
            ->get();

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
            'jumlah_titik' => ['nullable', 'integer', 'min:1', 'max:999'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:2000'],
            'foto_kerusakan' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'foto_tambahan' => ['nullable', 'array', 'max:4'],
            'foto_tambahan.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'latitude' => [
                'required',
                'numeric',
                'between:' . config('laporfas.map_bounds.min_lat', -3.79) . ',' . config('laporfas.map_bounds.max_lat', -3.73),
            ],
            'longitude' => [
                'required',
                'numeric',
                'between:' . config('laporfas.map_bounds.min_lng', 114.735) . ',' . config('laporfas.map_bounds.max_lng', 114.79),
            ],
        ], [
            'latitude.between' => config('laporfas.map_bounds.strict_bounds_message'),
            'longitude.between' => config('laporfas.map_bounds.strict_bounds_message'),
        ]);

        $fotoPath = $request->file('foto_kerusakan')->store('pengaduan', 'public');

        $fotoTambahanPaths = [];
        if ($request->hasFile('foto_tambahan')) {
            foreach ($request->file('foto_tambahan') as $extraFile) {
                $fotoTambahanPaths[] = $extraFile->store('pengaduan', 'public');
            }
        }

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
            'jumlah_titik' => (int) ($validated['jumlah_titik'] ?? 1),
            'deskripsi' => $validated['deskripsi'],
            'foto_kerusakan' => $fotoPath,
            'foto_tambahan' => $fotoTambahanPaths !== [] ? $fotoTambahanPaths : null,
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
