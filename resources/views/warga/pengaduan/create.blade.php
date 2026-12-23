@extends('layouts.app')

@section('title', 'Buat Pengaduan Kerusakan')
@section('breadcrumb', 'WARGA / PENGADUAN / BUAT LAPORAN')

@section('header_actions')
    <a href="{{ route('warga.dashboard') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('warga.pengaduan.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Blok 1: Data Pelapor --}}
        <div class="card">
            <h2 style="margin-bottom: 1rem;">Blok 1: Data Pelapor</h2>

            <div class="form-grid-2">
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

                <div class="form-group">
                    <label for="alamat_pelapor">Alamat Pelapor</label>
                    <input id="alamat_pelapor" type="text" name="alamat_pelapor" value="{{ old('alamat_pelapor') }}" placeholder="Contoh: Jl. Desa Panggung RT 01" required>
                </div>
            </div>
        </div>

        {{-- Blok 2: Info & Foto Kerusakan --}}
        <div class="card">
            <h2 style="margin-bottom: 1rem;">Blok 2: Info &amp; Foto Kerusakan</h2>

            <div class="form-grid-3">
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
                        <option value="">-- Pilih jika sudah terdaftar --</option>
                        @foreach ($fasilitasList as $fasilitas)
                            <option
                                value="{{ $fasilitas->id }}"
                                data-jenis-id="{{ $fasilitas->jenis_fasilitas_id }}"
                                data-lat="{{ $fasilitas->latitude }}"
                                data-lng="{{ $fasilitas->longitude }}"
                                @selected(old('fasilitas_id') == $fasilitas->id)
                            >
                                {{ $fasilitas->kode_fasilitas }} — {{ $fasilitas->nama_fasilitas }} ({{ $fasilitas->rt?->dusun?->nama_dusun ?? '-' }} / RT {{ $fasilitas->rt?->nomor_rt ?? '-' }})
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
                    <label for="jumlah_titik">Jumlah Titik Kerusakan (Opsional)</label>
                    <input id="jumlah_titik" type="number" name="jumlah_titik" min="1" max="999" value="{{ old('jumlah_titik', 1) }}">
                </div>

                <div class="form-group form-span-full">
                    <label for="deskripsi">Deskripsi Kerusakan</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" required placeholder="Jelaskan kondisi kerusakan, jumlah titik gangguan, durasi/lama kerusakan (mis. mesin sumur bor mati sejak 3 hari lalu), dan patokan lokasi...">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="foto_kerusakan">Foto Utama Kerusakan (JPG, PNG, WEBP, maks. 3MB)</label>
                    <input id="foto_kerusakan" type="file" name="foto_kerusakan" accept=".jpg,.jpeg,.png,.webp" required>
                </div>

                <div class="form-group">
                    <label for="foto_tambahan">Foto Tambahan (Opsional, maks. 4 foto)</label>
                    <input id="foto_tambahan" type="file" name="foto_tambahan[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                </div>
            </div>
        </div>

        {{-- Blok 3: Pilih Titik Peta --}}
        <div class="card">
            <h2 style="margin-bottom: 0.75rem;">Blok 3: Pilih Titik Peta (Koordinat Lokasi)</h2>

            <x-map-picker
                lat-name="latitude"
                lng-name="longitude"
                :lat-value="old('latitude', number_format((float) config('laporfas.map_center.lat', -3.7600218), 7, '.', ''))"
                :lng-value="old('longitude', number_format((float) config('laporfas.map_center.lng', 114.7669410), 7, '.', ''))"
                :required="true"
            />

            <div class="form-actions">
                <a href="{{ route('warga.dashboard') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        const fasilitasSelect = document.getElementById('fasilitas_id');
        const jenisSelect = document.getElementById('jenis_fasilitas_id');
        if (!fasilitasSelect || !jenisSelect) return;

        fasilitasSelect.addEventListener('change', function () {
            const option = fasilitasSelect.options[fasilitasSelect.selectedIndex];
            if (!option || !option.value) return;

            const jenisId = option.getAttribute('data-jenis-id');
            if (jenisId) {
                jenisSelect.value = jenisId;
            }

            const lat = option.getAttribute('data-lat');
            const lng = option.getAttribute('data-lng');
            const latInput = document.querySelector('input[name="latitude"]');
            const lngInput = document.querySelector('input[name="longitude"]');

            if (lat && lng && latInput && lngInput) {
                latInput.value = Number(lat).toFixed(7);
                lngInput.value = Number(lng).toFixed(7);
                latInput.dispatchEvent(new Event('change'));
            }
        });
    })();
</script>
@endpush
