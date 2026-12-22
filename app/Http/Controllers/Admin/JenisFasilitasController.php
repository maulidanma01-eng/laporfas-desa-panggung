<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisFasilitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JenisFasilitasController extends Controller
{
    public function index(): View
    {
        $jenisFasilitas = JenisFasilitas::withCount('fasilitas')
            ->orderBy('nama_jenis')
            ->paginate(15);

        return view('admin.jenis_fasilitas.index', compact('jenisFasilitas'));
    }

    public function create(): View
    {
        return view('admin.jenis_fasilitas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateJenis($request);

        JenisFasilitas::create($validated);

        return redirect()
            ->route('admin.jenis-fasilitas.index')
            ->with('success', 'Jenis fasilitas berhasil ditambahkan.');
    }

    public function edit(JenisFasilitas $jenisFasilitas): View
    {
        return view('admin.jenis_fasilitas.edit', compact('jenisFasilitas'));
    }

    public function update(Request $request, JenisFasilitas $jenisFasilitas): RedirectResponse
    {
        $validated = $this->validateJenis($request, $jenisFasilitas);

        $jenisFasilitas->update($validated);

        return redirect()
            ->route('admin.jenis-fasilitas.index')
            ->with('success', 'Jenis fasilitas berhasil diperbarui.');
    }

    public function destroy(JenisFasilitas $jenisFasilitas): RedirectResponse
    {
        if ($jenisFasilitas->fasilitas()->exists()) {
            return back()->with('error', 'Jenis fasilitas tidak dapat dihapus karena masih digunakan oleh data fasilitas.');
        }

        $jenisFasilitas->delete();

        return redirect()
            ->route('admin.jenis-fasilitas.index')
            ->with('success', 'Jenis fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateJenis(Request $request, ?JenisFasilitas $jenisFasilitas = null): array
    {
        return $request->validate([
            'nama_jenis' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jenis_fasilitas', 'nama_jenis')->ignore($jenisFasilitas?->id),
            ],
            'ikon_marker' => ['required', 'string', 'max:50'],
            'warna_marker' => ['required', 'string', 'max:30'],
        ]);
    }
}
