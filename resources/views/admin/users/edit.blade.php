@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Edit Pengguna: {{ $user->name }}</h1>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="text" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP (Opsional)</label>
                <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    @foreach (['warga', 'rt', 'kadus', 'kades', 'admin'] as $r)
                        <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ strtoupper($r) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="dusun_id">Dusun (Wajib untuk Kadus, RT, Warga)</label>
                <select id="dusun_id" name="dusun_id">
                    <option value="">-- Tidak Ada (Admin/Kades) --</option>
                    @foreach ($dusuns as $dusun)
                        <option value="{{ $dusun->id }}" @selected(old('dusun_id', $user->dusun_id) == $dusun->id)>{{ $dusun->nama_dusun }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="rt_id">RT (Wajib untuk RT dan Warga)</label>
                <select id="rt_id" name="rt_id">
                    <option value="">-- Tidak Ada --</option>
                    @foreach ($rts as $rt)
                        <option value="{{ $rt->id }}" @selected(old('rt_id', $user->rt_id) == $rt->id)>{{ $rt->dusun->nama_dusun ?? '-' }} - RT {{ $rt->nomor_rt }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password Baru (Kosongkan jika tidak diubah)</label>
                <input id="password" type="password" name="password" style="width:100%;max-width:460px;padding:0.5rem 0.65rem;border:1px solid #cbd5e1;border-radius:0.4rem;">
            </div>

            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
@endsection
