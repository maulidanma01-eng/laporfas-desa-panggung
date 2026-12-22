<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dusun;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with(['dusun', 'rt'])->orderBy('name');

        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $dusuns = Dusun::orderBy('nama_dusun')->get();
        $rts = Rt::with('dusun')->orderBy('dusun_id')->orderBy('nomor_rt')->get();

        return view('admin.users.create', compact('dusuns', 'rts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $dusuns = Dusun::orderBy('nama_dusun')->get();
        $rts = Rt::with('dusun')->orderBy('dusun_id')->orderBy('nomor_rt')->get();

        return view('admin.users.edit', compact('user', 'dusuns', 'rts'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateUser(Request $request, ?User $user = null): array
    {
        $passwordRules = $user
            ? ['nullable', 'string', 'min:8']
            : ['required', 'string', 'min:8'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(['admin', 'kades', 'kadus', 'rt', 'warga'])],
            'dusun_id' => ['nullable', 'exists:dusuns,id'],
            'rt_id' => ['nullable', 'exists:rts,id'],
            'password' => $passwordRules,
        ]);

        $role = $validated['role'];
        $dusunId = $validated['dusun_id'] ?? null;
        $rtId = $validated['rt_id'] ?? null;

        if (in_array($role, ['rt', 'warga'], true)) {
            if (! $dusunId || ! $rtId) {
                throw ValidationException::withMessages([
                    'rt_id' => 'Peran RT dan Warga wajib memilih Dusun dan RT.',
                ]);
            }

            $rt = Rt::find($rtId);
            if (! $rt || (int) $rt->dusun_id !== (int) $dusunId) {
                throw ValidationException::withMessages([
                    'rt_id' => 'RT yang dipilih tidak berada di dalam Dusun tersebut.',
                ]);
            }
        } elseif ($role === 'kadus') {
            if (! $dusunId) {
                throw ValidationException::withMessages([
                    'dusun_id' => 'Peran Kepala Dusun wajib memilih Dusun.',
                ]);
            }
            $validated['rt_id'] = null;
        } else {
            $validated['dusun_id'] = null;
            $validated['rt_id'] = null;
        }

        return $validated;
    }
}
