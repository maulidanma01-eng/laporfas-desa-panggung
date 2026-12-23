<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\JenisFasilitas;
use App\Models\Rt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FasilitasController extends Controller
{
    public function index(Request $request): View
    {
        $query = Fasilitas::with(['jenisFasilitas', 'rt.dusun'])
            ->withCount('pengaduans')
            ->latest();

        if ($request->filled('jenis_fasilitas_id')) {
            $query->where('jenis_fasilitas_id', $request->integer('jenis_fasilitas_id'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('kode_fasilitas', 'like', "%{$search}%")
                    ->orWhere('nama_fasilitas', 'like', "%{$search}%")
                    ->orWhere('alamat_lokasi', 'like', "%{$search}%");
            });
        }

        $fasilitas = $query->paginate(15)->withQueryString();
        $jenisList = JenisFasilitas::orderBy('nama_jenis')->get();

        return view('admin.fasilitas.index', compact('fasilitas', 'jenisList'));
    }

    public function create(): View
    {
        $jenisList = JenisFasilitas::orderBy('nama_jenis')->get();
        $rtList = Rt::with('dusun')->orderBy('dusun_id')->orderBy('nomor_rt')->get();

        return view('admin.fasilitas.create', compact('jenisList', 'rtList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFasilitas($request);

        Fasilitas::create($validated);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas): View
    {
        $jenisList = JenisFasilitas::orderBy('nama_jenis')->get();
        $rtList = Rt::with('dusun')->orderBy('dusun_id')->orderBy('nomor_rt')->get();

        return view('admin.fasilitas.edit', compact('fasilitas', 'jenisList', 'rtList'));
    }

    public function update(Request $request, Fasilitas $fasilitas): RedirectResponse
    {
        $validated = $this->validateFasilitas($request, $fasilitas);

        $fasilitas->update($validated);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas): RedirectResponse
    {
        $fasilitas->delete();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil dihapus.');
    }

    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_fasilitas.csv"',
        ];

        return response()->stream(function (): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Excel opens Indonesian characters cleanly
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'kode_fasilitas',
                'nama_fasilitas',
                'jenis_fasilitas',
                'nomor_rt',
                'kode_dusun',
                'alamat_lokasi',
                'latitude',
                'longitude',
                'kondisi_awal',
            ]);
            fputcsv($handle, [
                'FAS-PJU-001',
                'PJU Simpang Empat RT 01',
                'PJU',
                '01',
                'DSN-01',
                'Jl. Utama Desa Panggung RT 01',
                number_format((float) config('laporfas.map_center.lat', -3.7600218), 7, '.', ''),
                number_format((float) config('laporfas.map_center.lng', 114.7669410), 7, '.', ''),
                'Baik',
            ]);
            fclose($handle);
        }, 200, $headers);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);

            return back()->with('error', 'File CSV kosong.');
        }

        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $header = fgetcsv($handle, 0, $delimiter);
        if (! $header) {
            fclose($handle);

            return back()->with('error', 'Header CSV tidak ditemukan.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $columns = array_map(fn ($col) => strtolower(trim((string) $col)), $header);

        $required = ['kode_fasilitas', 'nama_fasilitas', 'jenis_fasilitas', 'nomor_rt', 'alamat_lokasi', 'kondisi_awal'];
        $missing = array_diff($required, $columns);
        if ($missing !== []) {
            fclose($handle);

            return back()->with('error', 'Kolom wajib tidak lengkap: '.implode(', ', $missing));
        }

        $jenisMap = JenisFasilitas::all()
            ->keyBy(fn (JenisFasilitas $j) => mb_strtolower(trim($j->nama_jenis)));

        $rts = Rt::with('dusun')->get();

        $imported = 0;
        $errors = [];
        $lineNumber = 1;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                $lineNumber++;
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }

                $data = [];
                foreach ($columns as $idx => $col) {
                    $data[$col] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
                }

                $kode = $data['kode_fasilitas'] ?? '';
                $nama = $data['nama_fasilitas'] ?? '';
                $jenisName = mb_strtolower($data['jenis_fasilitas'] ?? '');
                $nomorRt = $data['nomor_rt'] ?? '';
                $kodeDusun = $data['kode_dusun'] ?? '';
                $alamat = $data['alamat_lokasi'] ?? '';
                $kondisi = $data['kondisi_awal'] ?? '';

                if ($kode === '' || $nama === '' || $jenisName === '' || $nomorRt === '' || $alamat === '' || $kondisi === '') {
                    $errors[] = "Baris {$lineNumber}: kolom wajib tidak boleh kosong.";
                    continue;
                }

                $jenis = $jenisMap->get($jenisName);
                if (! $jenis) {
                    $errors[] = "Baris {$lineNumber}: jenis fasilitas '{$data['jenis_fasilitas']}' tidak ditemukan.";
                    continue;
                }

                $rt = $rts->first(function (Rt $item) use ($nomorRt, $kodeDusun): bool {
                    $matchRt = ltrim($item->nomor_rt, '0') === ltrim($nomorRt, '0') || $item->nomor_rt === $nomorRt;
                    if ($kodeDusun !== '') {
                        return $matchRt && strcasecmp($item->dusun->kode_dusun ?? '', $kodeDusun) === 0;
                    }

                    return $matchRt;
                });

                if (! $rt) {
                    $errors[] = "Baris {$lineNumber}: RT '{$nomorRt}' tidak ditemukan.";
                    continue;
                }

                $lat = ($data['latitude'] ?? '') !== '' ? (float) str_replace(',', '.', $data['latitude']) : null;
                $lng = ($data['longitude'] ?? '') !== '' ? (float) str_replace(',', '.', $data['longitude']) : null;

                Fasilitas::updateOrCreate(
                    ['kode_fasilitas' => $kode],
                    [
                        'jenis_fasilitas_id' => $jenis->id,
                        'rt_id' => $rt->id,
                        'nama_fasilitas' => $nama,
                        'alamat_lokasi' => $alamat,
                        'latitude' => $lat,
                        'longitude' => $lng,
                        'kondisi_awal' => $kondisi,
                    ]
                );

                $imported++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            fclose($handle);

            return back()->with('error', 'Gagal mengimpor data: '.$e->getMessage());
        }

        fclose($handle);

        $redirect = redirect()
            ->route('admin.fasilitas.index')
            ->with('success', "Import selesai: {$imported} data fasilitas berhasil diproses.");

        if ($errors !== []) {
            $redirect->with('import_errors', $errors);
        }

        return $redirect;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFasilitas(Request $request, ?Fasilitas $fasilitas = null): array
    {
        return $request->validate([
            'jenis_fasilitas_id' => ['required', 'exists:jenis_fasilitas,id'],
            'rt_id' => ['required', 'exists:rts,id'],
            'kode_fasilitas' => [
                'required',
                'string',
                'max:50',
                Rule::unique('fasilitas', 'kode_fasilitas')->ignore($fasilitas?->id),
            ],
            'nama_fasilitas' => ['required', 'string', 'max:150'],
            'alamat_lokasi' => ['required', 'string', 'max:255'],
            'latitude' => [
                'nullable',
                'numeric',
                'between:' . config('laporfas.map_bounds.min_lat', -3.79) . ',' . config('laporfas.map_bounds.max_lat', -3.73),
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'between:' . config('laporfas.map_bounds.min_lng', 114.735) . ',' . config('laporfas.map_bounds.max_lng', 114.79),
            ],
            'kondisi_awal' => ['required', 'string', 'max:50'],
        ], [
            'latitude.between' => config('laporfas.map_bounds.strict_bounds_message'),
            'longitude.between' => config('laporfas.map_bounds.strict_bounds_message'),
        ]);
    }
}
