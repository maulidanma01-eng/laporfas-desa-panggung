@extends('layouts.app')

@section('title', $rt->exists ? 'Edit RT' : 'Tambah RT')
@section('breadcrumb', 'ADMIN / MASTER WILAYAH / RT')

@section('header_actions')
    <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 1rem;">{{ $rt->exists ? 'Edit Data RT' : 'Tambah RT Baru' }}</h2>

        <form method="POST" action="{{ $rt->exists ? route('admin.wilayah.rt.update', $rt) : route('admin.wilayah.rt.store') }}">
            @csrf
            @if ($rt->exists)
                @method('PUT')
            @endif

            <div class="form-grid-3">
                <div class="form-group">
                    <label for="dusun_id">Dusun</label>
                    <select id="dusun_id" name="dusun_id" required>
                        <option value="">-- Pilih Dusun --</option>
                        @foreach ($dusuns as $dusun)
                            <option value="{{ $dusun->id }}" @selected(old('dusun_id', $rt->dusun_id) == $dusun->id)>{{ $dusun->nama_dusun }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="nomor_rt">Nomor RT</label>
                    <input id="nomor_rt" type="text" name="nomor_rt" value="{{ old('nomor_rt', $rt->nomor_rt) }}" placeholder="Contoh: 01" required>
                </div>

                <div class="form-group">
                    <label for="nama_ketua_rt">Nama Ketua RT</label>
                    <input id="nama_ketua_rt" type="text" name="nama_ketua_rt" value="{{ old('nama_ketua_rt', $rt->nama_ketua_rt) }}" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">{{ $rt->exists ? 'Simpan Perubahan' : 'Simpan RT' }}</button>
            </div>
        </form>
    </div>
@endsection
