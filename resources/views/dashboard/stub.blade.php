@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Selamat Datang di {{ $title }}</h2>
        <p style="margin-bottom: 1rem; color: #475569;">
            Anda masuk sebagai <strong>{{ $user->name }}</strong> dengan peran aktif
            <span class="role-badge">{{ $user->role }}</span>.
        </p>

        @if ($user->role === 'admin')
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-primary">Kelola Master Fasilitas</a>
                <a href="{{ route('admin.jenis-fasilitas.index') }}" class="btn btn-secondary">Kelola Jenis Fasilitas</a>
            </div>
        @endif
    </div>
@endsection
