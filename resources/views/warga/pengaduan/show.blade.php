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
    </div>

    @include('partials.pengaduan_detail', ['pengaduan' => $pengaduan])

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

    @include('partials.log_verifikasi', ['pengaduan' => $pengaduan])
@endsection
