@extends('layouts.app')

@section('title', 'Peta Kerusakan & Fasilitas Desa Panggung')

@section('content')
    <div class="card">
        <h1 style="margin-bottom: 0.25rem;">Peta Kerusakan &amp; Fasilitas Desa Panggung</h1>
        <p style="margin: 0; color: #475569; font-size: 0.9rem;">
            Sebaran titik fasilitas umum dan laporan kerusakan berbasis Leaflet &amp; OpenStreetMap.
        </p>
    </div>

    <x-map-viewer
        :fasilitas-markers="$fasilitasMarkers"
        :pengaduan-markers="$pengaduanMarkers"
        :jenis-list="$jenisList"
        :dusun-list="$dusunList"
        :rt-list="$rtList"
        :status-labels="$statusLabels"
    />
@endsection
