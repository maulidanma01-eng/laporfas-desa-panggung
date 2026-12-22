@extends('layouts.app')

@section('title', 'Detail Pengaduan ' . $pengaduan->kode_tiket)

@section('content')
    <div class="card">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom: 0.25rem;">Tiket: <code>{{ $pengaduan->kode_tiket }}</code></h1>
                <span class="role-badge">{{ $pengaduan->statusLabel() }}</span>
            </div>
            <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary">Kembali ke Semua Pengaduan</a>
        </div>
    </div>

    @include('partials.pengaduan_detail', ['pengaduan' => $pengaduan])

    @include('partials.log_verifikasi', ['pengaduan' => $pengaduan])
@endsection
