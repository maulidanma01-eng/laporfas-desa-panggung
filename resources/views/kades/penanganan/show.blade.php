@extends('layouts.app')

@section('title', 'Penanganan Kades ' . $pengaduan->kode_tiket)

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Tiket: <code>{{ $pengaduan->kode_tiket }}</code></h1>
                <span class="role-badge">{{ $pengaduan->statusLabel() }}</span>
            </div>
            <a href="{{ route('kades.penanganan.index') }}" class="btn btn-secondary">Kembali ke Antrean</a>
        </div>
    </div>

    @include('partials.pengaduan_detail', ['pengaduan' => $pengaduan])

    @can('handleAsKades', $pengaduan)
        <div class="card">
            <h2>Tindakan Penanganan Kepala Desa</h2>
            <form method="POST" action="{{ route('kades.penanganan.proses', $pengaduan) }}" enctype="multipart/form-data">
                @csrf

                @if ($pengaduan->status === 'terverifikasi')
                    <input type="hidden" name="aksi" value="proses">
                    <div class="form-group">
                        <label for="catatan">Catatan Penanganan (Wajib)</label>
                        <textarea id="catatan" name="catatan" rows="3" required placeholder="Tuliskan instruksi atau jadwal penanganan fasilitas...">{{ old('catatan') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Mulai Proses Penanganan</button>
                @elseif ($pengaduan->status === 'diproses')
                    <input type="hidden" name="aksi" value="selesai">
                    <div class="form-group">
                        <label for="catatan">Catatan Penyelesaian (Wajib)</label>
                        <textarea id="catatan" name="catatan" rows="3" required placeholder="Tuliskan keterangan hasil perbaikan fasilitas...">{{ old('catatan') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="foto_bukti">Foto Bukti Selesai (Opsional, JPG/PNG/WEBP maks. 3MB)</label>
                        <input id="foto_bukti" type="file" name="foto_bukti" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <button type="submit" class="btn btn-primary">Tandai Selesai Ditangani</button>
                @endif
            </form>
        </div>
    @endcan

    @include('partials.log_verifikasi', ['pengaduan' => $pengaduan])
@endsection
