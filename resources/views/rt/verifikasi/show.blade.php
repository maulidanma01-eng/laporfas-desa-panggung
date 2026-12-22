@extends('layouts.app')

@section('title', 'Verifikasi RT ' . $pengaduan->kode_tiket)

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Tiket: <code>{{ $pengaduan->kode_tiket }}</code></h1>
                <span class="role-badge">{{ $pengaduan->statusLabel() }}</span>
            </div>
            <a href="{{ route('rt.verifikasi.index') }}" class="btn btn-secondary">Kembali ke Antrean</a>
        </div>
    </div>

    @include('partials.pengaduan_detail', ['pengaduan' => $pengaduan])

    @can('verifyAsRt', $pengaduan)
        <div class="card">
            <h2>Tindakan Verifikasi Ketua RT</h2>
            <form method="POST" action="{{ route('rt.verifikasi.proses', $pengaduan) }}">
                @csrf

                <div class="form-group">
                    <label for="aksi">Keputusan</label>
                    <select id="aksi" name="aksi" required>
                        <option value="setujui">Setujui &amp; Teruskan ke Kepala Dusun</option>
                        <option value="tolak">Tolak Laporan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan Verifikasi (Wajib)</label>
                    <textarea id="catatan" name="catatan" rows="3" required placeholder="Tuliskan hasil pengecekan lapangan RT atau alasan penolakan...">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Keputusan RT</button>
            </form>
        </div>
    @endcan

    @include('partials.log_verifikasi', ['pengaduan' => $pengaduan])
@endsection
