@extends('layouts.app')

@section('title', $dusun->exists ? 'Edit Dusun' : 'Tambah Dusun')
@section('breadcrumb', 'ADMIN / MASTER WILAYAH / DUSUN')

@section('header_actions')
    <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 1rem;">{{ $dusun->exists ? 'Edit Data Dusun' : 'Tambah Dusun Baru' }}</h2>

        <form method="POST" action="{{ $dusun->exists ? route('admin.wilayah.dusun.update', $dusun) : route('admin.wilayah.dusun.store') }}">
            @csrf
            @if ($dusun->exists)
                @method('PUT')
            @endif

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="kode_dusun">Kode Dusun</label>
                    <input id="kode_dusun" type="text" name="kode_dusun" value="{{ old('kode_dusun', $dusun->kode_dusun) }}" placeholder="Contoh: DSN-01" required>
                </div>

                <div class="form-group">
                    <label for="nama_dusun">Nama Dusun</label>
                    <input id="nama_dusun" type="text" name="nama_dusun" value="{{ old('nama_dusun', $dusun->nama_dusun) }}" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">{{ $dusun->exists ? 'Simpan Perubahan' : 'Simpan Dusun' }}</button>
            </div>
        </form>
    </div>
@endsection
