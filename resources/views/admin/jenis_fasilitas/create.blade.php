@extends('admin.layout')

@section('title', 'Tambah Jenis Fasilitas')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Tambah Jenis Fasilitas</h1>
            <a href="{{ route('admin.jenis-fasilitas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form method="POST" action="{{ route('admin.jenis-fasilitas.store') }}">
            @csrf

            <div class="form-group">
                <label for="nama_jenis">Nama Jenis</label>
                <input id="nama_jenis" type="text" name="nama_jenis" value="{{ old('nama_jenis') }}" required>
            </div>

            <div class="form-group">
                <label for="ikon_marker">Ikon Marker</label>
                <input id="ikon_marker" type="text" name="ikon_marker" value="{{ old('ikon_marker', 'map-pin') }}" required>
            </div>

            <div class="form-group">
                <label for="warna_marker">Warna Marker (Hex)</label>
                <input id="warna_marker" type="text" name="warna_marker" value="{{ old('warna_marker', '#0f766e') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection
