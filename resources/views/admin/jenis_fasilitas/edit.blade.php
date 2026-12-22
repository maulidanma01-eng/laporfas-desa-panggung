@extends('admin.layout')

@section('title', 'Edit Jenis Fasilitas')

@section('content')
    <div class="card">
        <div class="flex-between">
            <h1>Edit Jenis Fasilitas</h1>
            <a href="{{ route('admin.jenis-fasilitas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form method="POST" action="{{ route('admin.jenis-fasilitas.update', $jenisFasilitas) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_jenis">Nama Jenis</label>
                <input id="nama_jenis" type="text" name="nama_jenis" value="{{ old('nama_jenis', $jenisFasilitas->nama_jenis) }}" required>
            </div>

            <div class="form-group">
                <label for="ikon_marker">Ikon Marker</label>
                <input id="ikon_marker" type="text" name="ikon_marker" value="{{ old('ikon_marker', $jenisFasilitas->ikon_marker) }}" required>
            </div>

            <div class="form-group">
                <label for="warna_marker">Warna Marker (Hex)</label>
                <input id="warna_marker" type="text" name="warna_marker" value="{{ old('warna_marker', $jenisFasilitas->warna_marker) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
@endsection
