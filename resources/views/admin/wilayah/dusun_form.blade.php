@extends('layouts.app')

@section('title', $dusun->exists ? 'Edit Dusun' : 'Tambah Dusun')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>{{ $dusun->exists ? 'Edit Dusun' : 'Tambah Dusun' }}</h1>
            <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form method="POST" action="{{ $dusun->exists ? route('admin.wilayah.dusun.update', $dusun) : route('admin.wilayah.dusun.store') }}">
            @csrf
            @if ($dusun->exists)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="kode_dusun">Kode Dusun</label>
                <input id="kode_dusun" type="text" name="kode_dusun" value="{{ old('kode_dusun', $dusun->kode_dusun) }}" placeholder="Contoh: DSN-01" required>
            </div>

            <div class="form-group">
                <label for="nama_dusun">Nama Dusun</label>
                <input id="nama_dusun" type="text" name="nama_dusun" value="{{ old('nama_dusun', $dusun->nama_dusun) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">{{ $dusun->exists ? 'Perbarui' : 'Simpan' }}</button>
        </form>
    </div>
@endsection
