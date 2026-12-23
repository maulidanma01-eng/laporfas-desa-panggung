@extends('layouts.app')

@section('title', 'Edit Data Fasilitas')
@section('breadcrumb', 'ADMIN / MASTER FASILITAS / EDIT')

@section('header_actions')
    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.fasilitas.update', $fasilitas) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <h2 style="margin-bottom: 1rem;">Identitas &amp; Lokasi Fasilitas</h2>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="kode_fasilitas">Kode Fasilitas</label>
                    <input id="kode_fasilitas" type="text" name="kode_fasilitas" value="{{ old('kode_fasilitas', $fasilitas->kode_fasilitas) }}" required>
                </div>

                <div class="form-group">
                    <label for="nama_fasilitas">Nama Fasilitas</label>
                    <input id="nama_fasilitas" type="text" name="nama_fasilitas" value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}" required>
                </div>

                <div class="form-group">
                    <label for="jenis_fasilitas_id">Jenis Fasilitas</label>
                    <select id="jenis_fasilitas_id" name="jenis_fasilitas_id" required>
                        @foreach ($jenisList as $jenis)
                            <option value="{{ $jenis->id }}" @selected(old('jenis_fasilitas_id', $fasilitas->jenis_fasilitas_id) == $jenis->id)>
                                {{ $jenis->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="rt_id">Wilayah (Dusun / RT)</label>
                    <select id="rt_id" name="rt_id" required>
                        @foreach ($rtList as $rt)
                            <option value="{{ $rt->id }}" @selected(old('rt_id', $fasilitas->rt_id) == $rt->id)>
                                {{ $rt->dusun->nama_dusun ?? '-' }} - RT {{ $rt->nomor_rt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="kondisi_awal">Kondisi Awal</label>
                    <input id="kondisi_awal" type="text" name="kondisi_awal" value="{{ old('kondisi_awal', $fasilitas->kondisi_awal) }}" required>
                </div>

                <div class="form-group">
                    <label for="alamat_lokasi">Alamat / Lokasi</label>
                    <input id="alamat_lokasi" type="text" name="alamat_lokasi" value="{{ old('alamat_lokasi', $fasilitas->alamat_lokasi) }}" required>
                </div>
            </div>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 0.75rem;">Titik Lokasi Peta (Opsional)</h2>
            <x-map-picker
                lat-name="latitude"
                lng-name="longitude"
                :lat-value="old('latitude', $fasilitas->latitude)"
                :lng-value="old('longitude', $fasilitas->longitude)"
                :required="false"
            />

            <div class="form-actions">
                <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form>
@endsection
