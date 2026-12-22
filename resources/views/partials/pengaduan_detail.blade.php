<div class="card">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.25rem;">
        <div>
            <h2>Informasi Pelapor &amp; Lokasi</h2>
            <p><strong>Nama Pelapor:</strong> {{ $pengaduan->nama_pelapor }}</p>
            <p><strong>No. HP:</strong> {{ $pengaduan->no_hp_pelapor }}</p>
            <p><strong>Alamat:</strong> {{ $pengaduan->alamat_pelapor }}</p>
            <p><strong>Wilayah:</strong> {{ $pengaduan->rt->dusun->nama_dusun ?? '-' }} / RT {{ $pengaduan->rt->nomor_rt ?? '-' }}</p>
            <p><strong>Koordinat:</strong> {{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}</p>
        </div>

        <div>
            <h2>Detail Kerusakan</h2>
            <p><strong>Jenis Fasilitas:</strong> {{ $pengaduan->jenisFasilitas->nama_jenis ?? '-' }}</p>
            <p><strong>Fasilitas Terdaftar:</strong> {{ $pengaduan->fasilitas->nama_fasilitas ?? 'Tidak ditentukan' }}</p>
            <p><strong>Tingkat Keparahan:</strong> {{ $pengaduan->keparahanLabel() }}</p>
            <p><strong>Tanggal Lapor:</strong> {{ $pengaduan->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Deskripsi:</strong><br>{{ $pengaduan->deskripsi }}</p>
        </div>
    </div>
</div>

<div class="card">
    <h2>Foto Kerusakan</h2>
    <img src="{{ asset('storage/' . $pengaduan->foto_kerusakan) }}" alt="Foto Kerusakan {{ $pengaduan->kode_tiket }}" style="max-width: 100%; max-height: 360px; border-radius: 0.5rem; border: 1px solid #e2e8f0;">
</div>
