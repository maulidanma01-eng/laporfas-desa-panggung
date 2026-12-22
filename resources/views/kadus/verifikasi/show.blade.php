@extends('layouts.app')

@section('title', 'Verifikasi Kadus ' . $pengaduan->kode_tiket)

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Tiket: <code>{{ $pengaduan->kode_tiket }}</code></h1>
                <span class="role-badge">{{ $pengaduan->statusLabel() }}</span>
            </div>
            <a href="{{ route('kadus.verifikasi.index') }}" class="btn btn-secondary">Kembali ke Antrean</a>
        </div>
    </div>

    @include('partials.pengaduan_detail', ['pengaduan' => $pengaduan])

    @can('verifyAsKadus', $pengaduan)
        <div class="card">
            <h2>Tindakan Verifikasi Kepala Dusun</h2>
            <form method="POST" action="{{ route('kadus.verifikasi.proses', $pengaduan) }}">
                @csrf

                <div class="form-group">
                    <label for="aksi">Keputusan</label>
                    <select id="aksi" name="aksi" required>
                        <option value="setujui">Setujui (Terverifikasi) &amp; Teruskan ke Kepala Desa</option>
                        <option value="tolak">Tolak Laporan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan Verifikasi (Wajib)</label>
                    <textarea id="catatan" name="catatan" rows="3" required placeholder="Tuliskan catatan verifikasi Kepala Dusun...">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Keputusan Kadus</button>
            </form>
        </div>
    @endcan

    @include('partials.log_verifikasi', ['pengaduan' => $pengaduan])
@endsection
