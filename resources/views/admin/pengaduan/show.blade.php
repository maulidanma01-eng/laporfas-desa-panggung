@extends('layouts.app')

@section('title', 'Detail Pengaduan ' . $pengaduan->kode_tiket)
@section('breadcrumb', 'ADMIN / PENGADUAN / ' . $pengaduan->kode_tiket)

@section('header_actions')
    <button type="button" class="btn btn-secondary btn-sm no-print" onclick="window.print()">Cetak Ringkasan</button>
    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary btn-sm no-print">Kembali ke Semua Pengaduan</a>
@endsection

@push('styles')
<style>
    .stepper {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 0.5rem;
    }
    .step-item {
        padding: 0.55rem 0.7rem;
        border-radius: 0.5rem;
        border: 1px solid #E3EAE6;
        background: #F7F9F8;
        font-size: 0.8rem;
        color: #52635A;
    }
    .step-item.is-done {
        background: #E6F7F0;
        border-color: #A7F3D0;
        color: #065F46;
        font-weight: 600;
    }
    .step-item.is-current {
        background: #0F5132;
        border-color: #0F5132;
        color: #FFFFFF;
        font-weight: 600;
    }
    .step-num {
        font-size: 0.72rem;
        opacity: 0.85;
        display: block;
    }
</style>
@endpush

@section('content')
    <div class="card">
        <div class="flex-between" style="margin-bottom: 1rem;">
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <h1 style="margin: 0;">Tiket <code id="kode-tiket-text">{{ $pengaduan->kode_tiket }}</code></h1>
                <button type="button" id="btn-copy-tiket" class="btn btn-secondary btn-sm no-print" onclick="copyTicketCode()">Salin Kode</button>
                <span class="badge badge-{{ $pengaduan->status }}">{{ $pengaduan->statusLabel() }}</span>
            </div>
            <span class="tabular" style="font-size: 0.84rem; color: #52635A;">
                Dilaporkan: {{ $pengaduan->created_at->format('d/m/Y H:i') }}
            </span>
        </div>

        @php
            $flow = \App\Models\Pengaduan::STATUS_FLOW;
            $shortLabels = [
                'diterima' => 'Diterima',
                'verifikasi_rt' => 'Verifikasi RT',
                'verifikasi_kadus' => 'Verifikasi Kadus',
                'terverifikasi' => 'Terverifikasi',
                'diproses' => 'Diproses',
                'selesai' => 'Selesai',
            ];
            $currentIdx = array_search($pengaduan->status, $flow, true);
        @endphp

        @if ($pengaduan->status === 'ditolak')
            <div class="alert alert-error" style="margin-bottom: 0;">
                <strong>Status Laporan: Ditolak.</strong> Lihat catatan penolakan pada tabel Riwayat Log Verifikasi di bawah.
            </div>
        @else
            <div class="stepper">
                @foreach ($flow as $idx => $step)
                    @php
                        $isCurrent = $pengaduan->status === $step;
                        $isDone = $currentIdx !== false && $idx < $currentIdx;
                    @endphp
                    <div class="step-item {{ $isCurrent ? 'is-current' : ($isDone ? 'is-done' : '') }}">
                        <span class="step-num tabular">Tahap {{ $idx + 1 }}</span>
                        <span>{{ $shortLabels[$step] ?? $step }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @include('partials.pengaduan_detail', ['pengaduan' => $pengaduan])

    @include('partials.log_verifikasi', ['pengaduan' => $pengaduan])
@endsection

@push('scripts')
<script>
    function copyTicketCode() {
        const text = document.getElementById('kode-tiket-text')?.textContent?.trim();
        const btn = document.getElementById('btn-copy-tiket');
        if (!text || !btn) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function () {
                btn.textContent = 'Tersalin!';
                setTimeout(function () { btn.textContent = 'Salin Kode'; }, 1800);
            });
        }
    }
</script>
@endpush
