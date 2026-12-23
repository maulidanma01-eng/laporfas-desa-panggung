<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.25rem; margin-bottom: 1.2rem;">
    <div class="card" style="margin-bottom: 0;">
        <h2 style="margin-bottom: 0.9rem;">Informasi Pelapor &amp; Lokasi</h2>
        <dl style="display: grid; grid-template-columns: 130px 1fr; gap: 0.55rem 0.75rem; margin: 0; font-size: 0.875rem;">
            <dt style="color: #52635A; font-weight: 600;">Nama Pelapor</dt>
            <dd style="margin: 0;">{{ $pengaduan->nama_pelapor }}</dd>

            <dt style="color: #52635A; font-weight: 600;">No. HP</dt>
            <dd style="margin: 0;" class="tabular">{{ $pengaduan->no_hp_pelapor }}</dd>

            <dt style="color: #52635A; font-weight: 600;">Alamat</dt>
            <dd style="margin: 0;">{{ $pengaduan->alamat_pelapor }}</dd>

            <dt style="color: #52635A; font-weight: 600;">Wilayah</dt>
            <dd style="margin: 0;">{{ $pengaduan->rt->dusun->nama_dusun ?? '-' }} / RT {{ $pengaduan->rt->nomor_rt ?? '-' }}</dd>

            <dt style="color: #52635A; font-weight: 600;">Koordinat</dt>
            <dd style="margin: 0;" class="tabular">
                {{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}
                <a href="{{ route('peta.index') }}" class="btn btn-secondary btn-sm no-print" style="margin-left: 0.4rem;">Buka di Peta</a>
            </dd>
        </dl>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <h2 style="margin-bottom: 0.9rem;">Detail Kerusakan</h2>
        <dl style="display: grid; grid-template-columns: 135px 1fr; gap: 0.55rem 0.75rem; margin: 0; font-size: 0.875rem;">
            <dt style="color: #52635A; font-weight: 600;">Jenis Fasilitas</dt>
            <dd style="margin: 0;">{{ $pengaduan->jenisFasilitas->nama_jenis ?? '-' }}</dd>

            <dt style="color: #52635A; font-weight: 600;">Fasilitas Terdaftar</dt>
            <dd style="margin: 0;">{{ $pengaduan->fasilitas->nama_fasilitas ?? 'Tidak ditentukan' }}</dd>

            <dt style="color: #52635A; font-weight: 600;">Tingkat Keparahan</dt>
            <dd style="margin: 0;"><span class="badge badge-{{ $pengaduan->tingkat_keparahan }}">{{ $pengaduan->keparahanLabel() }}</span></dd>

            <dt style="color: #52635A; font-weight: 600;">Jumlah Titik</dt>
            <dd style="margin: 0;" class="tabular">{{ $pengaduan->jumlah_titik ?? 1 }} titik</dd>

            <dt style="color: #52635A; font-weight: 600;">Tanggal Lapor</dt>
            <dd style="margin: 0;" class="tabular">{{ $pengaduan->created_at->format('d/m/Y H:i') }}</dd>

            <dt style="color: #52635A; font-weight: 600;">Deskripsi</dt>
            <dd style="margin: 0;">{{ $pengaduan->deskripsi }}</dd>
        </dl>
    </div>
</div>

<div class="card">
    @php
        $allPhotos = array_values(array_filter(array_merge(
            [$pengaduan->foto_kerusakan],
            is_array($pengaduan->foto_tambahan) ? $pengaduan->foto_tambahan : []
        )));
    @endphp
    <div class="flex-between" style="margin-bottom: 0.75rem;">
        <h2 style="margin: 0;">Foto Kerusakan ({{ count($allPhotos) }} foto)</h2>
        <a href="{{ asset('storage/' . $pengaduan->foto_kerusakan) }}" target="_blank" class="btn btn-secondary btn-sm no-print">Lihat Foto Utama</a>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.85rem;">
        @foreach ($allPhotos as $idx => $photoPath)
            <a href="{{ asset('storage/' . $photoPath) }}" target="_blank" style="display: block; text-decoration: none;">
                <img
                    src="{{ asset('storage/' . $photoPath) }}"
                    alt="Foto Kerusakan {{ $pengaduan->kode_tiket }} #{{ $idx + 1 }}"
                    style="width: 100%; height: 220px; object-fit: cover; border-radius: 0.55rem; border: 1px solid #E3EAE6; display: block;"
                >
            </a>
        @endforeach
    </div>
</div>
