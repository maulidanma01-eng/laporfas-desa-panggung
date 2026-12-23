@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('breadcrumb', 'ADMIN / KELOLA PENGGUNA / TAMBAH')

@section('header_actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 1rem;">Data Akun Pengguna</h2>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="text" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">No. HP (Opsional)</label>
                    <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}">
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        @foreach (['warga', 'rt', 'kadus', 'kades', 'admin'] as $r)
                            <option value="{{ $r }}" @selected(old('role', 'warga') === $r)>{{ strtoupper($r) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="dusun_id">Dusun (Wajib untuk Kadus, RT, Warga)</label>
                    <select id="dusun_id" name="dusun_id">
                        <option value="">-- Tidak Ada (Admin/Kades) --</option>
                        @foreach ($dusuns as $dusun)
                            <option value="{{ $dusun->id }}" @selected(old('dusun_id') == $dusun->id)>{{ $dusun->nama_dusun }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="rt_id">RT (Wajib untuk RT dan Warga)</label>
                    <select id="rt_id" name="rt_id">
                        <option value="">-- Tidak Ada --</option>
                        @foreach ($rts as $rt)
                            <option value="{{ $rt->id }}" @selected(old('rt_id') == $rt->id)>{{ $rt->dusun->nama_dusun ?? '-' }} - RT {{ $rt->nomor_rt }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group form-span-full">
                    <label for="password">Password (minimal 8 karakter)</label>
                    <input id="password" type="password" name="password" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
            </div>
        </form>
    </div>
@endsection
