@extends('layouts.app')

@section('title', 'Buat Pengaduan Kerusakan')

@section('content')
    <form method="POST" action="{{ route('warga.pengaduan.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Blok 1: Data Pelapor --}}
        <div class="card">
            <h2>Blok 1: Data Pelapor</h2>
            <div class="form-group">
                <label for="nama_pelapor">Nama Lengkap Pelapor</label>
                <input id="nama_pelapor" type="text" name="nama_pelapor" value="{{ old('nama_pelapor', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="no_hp_pelapor">No. HP / WhatsApp</label>
                <input id="no_hp_pelapor" type="text" name="no_hp_pelapor" value="{{ old('no_hp_pelapor', $user->no_hp) }}" placeholder="08xxxxxxxxxx" required>
            </div>

            <div class="form-group">
                <label for="rt_id">Wilayah (Dusun / RT)</label>
                <select id="rt_id" name="rt_id" required>
                    @foreach ($rtList as $rt)
                        <option value="{{ $rt->id }}" @selected(old('rt_id', $user->rt_id) == $rt->id)>
                            {{ $rt->dusun->nama_dusun ?? '-' }} - RT {{ $rt->nomor_rt }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="alamat_pelapor">Alamat Pelapor</label>
                <input id="alamat_pelapor" type="text" name="alamat_pelapor" value="{{ old('alamat_pelapor') }}" placeholder="Contoh: Jl. Desa Panggung RT 01" required>
            </div>
        </div>

        {{-- Blok 2: Info & Foto Kerusakan --}}
        <div class="card">
            <h2>Blok 2: Info &amp; Foto Kerusakan</h2>
            <div class="form-group">
                <label for="jenis_fasilitas_id">Jenis Fasilitas</label>
                <select id="jenis_fasilitas_id" name="jenis_fasilitas_id" required>
                    <option value="">-- Pilih Jenis Fasilitas --</option>
                    @foreach ($jenisList as $jenis)
                        <option value="{{ $jenis->id }}" @selected(old('jenis_fasilitas_id') == $jenis->id)>
                            {{ $jenis->nama_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="fasilitas_id">Fasilitas Terdaftar (Opsional)</label>
                <select id="fasilitas_id" name="fasilitas_id">
                    <option value="">-- Pilih jika sudah terdaftar di Master Fasilitas --</option>
                    @foreach ($fasilitasList as $fasilitas)
                        <option value="{{ $fasilitas->id }}" @selected(old('fasilitas_id') == $fasilitas->id)>
                            {{ $fasilitas->kode_fasilitas }} — {{ $fasilitas->nama_fasilitas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tingkat_keparahan">Tingkat Keparahan</label>
                <select id="tingkat_keparahan" name="tingkat_keparahan" required>
                    <option value="ringan" @selected(old('tingkat_keparahan') === 'ringan')>Ringan</option>
                    <option value="sedang" @selected(old('tingkat_keparahan', 'sedang') === 'sedang')>Sedang</option>
                    <option value="berat" @selected(old('tingkat_keparahan') === 'berat')>Berat</option>
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Kerusakan</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required placeholder="Jelaskan kondisi kerusakan dan patokan lokasi...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="foto_kerusakan">Foto Kerusakan (JPG, PNG, WEBP, maks. 3MB)</label>
                <input id="foto_kerusakan" type="file" name="foto_kerusakan" accept=".jpg,.jpeg,.png,.webp" required>
            </div>
        </div>

        {{-- Blok 3: Pilih Titik Peta --}}
        <div class="card">
            <h2>Blok 3: Pilih Titik Peta (Koordinat Lokasi)</h2>
            <p style="font-size: 0.875rem; color: #475569; margin-top: 0;">
                Masukkan koordinat lokasi kerusakan (pemilih titik peta Leaflet interaktif akan ditambahkan pada tahap berikutnya).
            </p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="latitude">Latitude</label>
                    <input id="latitude" type="number" step="0.0000001" name="latitude" value="{{ old('latitude', '-3.8123450') }}" required>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="longitude">Longitude</label>
                    <input id="longitude" type="number" step="0.0000001" name="longitude" value="{{ old('longitude', '114.7654320') }}" required>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
            <a href="{{ route('warga.dashboard') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
