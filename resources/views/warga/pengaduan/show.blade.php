@extends('layouts.app')

@section('title', 'Detail Pengaduan ' . $pengaduan->kode_tiket)

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Tiket: <code>{{ $pengaduan->kode_tiket }}</code></h1>
                <span class="role-badge">{{ $pengaduan->statusLabel() }}</span>
            </div>
            <a href="{{ route('warga.pengaduan.index') }}" class="btn btn-secondary">Kembali ke Status Laporan</a>
        </div>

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

    <div class="card">
        <h2>Riwayat Progres Status</h2>
        @php
            $flow = \App\Models\Pengaduan::STATUS_FLOW;
            $currentIndex = array_search($pengaduan->status, $flow, true);
        @endphp

        @if ($pengaduan->status === 'ditolak')
            <div class="alert alert-error" style="margin-bottom: 0;">
                Laporan berstatus <strong>Ditolak</strong>.
            </div>
        @else
            <ol style="margin: 0; padding-left: 1.25rem; display: grid; gap: 0.5rem;">
                @foreach ($flow as $idx => $step)
                    @php
                        $reached = $currentIndex !== false && $idx <= $currentIndex;
                    @endphp
                    <li style="color: {{ $reached ? '#0f766e' : '#94a3b8' }}; font-weight: {{ $reached ? '700' : '400' }};">
                        {{ \App\Models\Pengaduan::STATUS_LABELS[$step] }}
                        @if ($pengaduan->status === $step)
                            <span class="role-badge">Saat Ini</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
@endsection
