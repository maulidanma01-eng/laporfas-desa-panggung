@props([
    'fasilitasMarkers' => [],
    'pengaduanMarkers' => [],
    'jenisList' => collect(),
    'dusunList' => collect(),
    'rtList' => collect(),
    'statusLabels' => [],
])

@php
    $uid = 'mv_' . \Illuminate\Support\Str::random(6);
@endphp

@once
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
        <style>
            .leaflet-viewer-box {
                width: 100%;
                height: 480px;
                border-radius: 0.5rem;
                border: 1px solid #cbd5e1;
                background: #f1f5f9;
                z-index: 1;
            }
            .map-legend {
                display: flex;
                flex-wrap: wrap;
                gap: 0.65rem 1.1rem;
                font-size: 0.82rem;
                margin-top: 0.75rem;
                color: #334155;
            }
            .legend-item {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
            }
            .legend-swatch {
                width: 12px;
                height: 12px;
                border-radius: 9999px;
                display: inline-block;
                border: 1px solid rgba(0, 0, 0, 0.2);
            }
            .map-fallback-alert {
                display: none;
                margin-bottom: 0.75rem;
                padding: 0.65rem 0.85rem;
                border-radius: 0.45rem;
                background: #fef3c7;
                color: #92400e;
                border: 1px solid #fde68a;
                font-size: 0.85rem;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @endpush
@endonce

<div class="card">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 0.75rem; margin-bottom: 1rem;">
        <div>
            <label for="{{ $uid }}_layer">Tampilkan Data</label>
            <select id="{{ $uid }}_layer">
                <option value="semua">Fasilitas &amp; Pengaduan</option>
                <option value="pengaduan">Hanya Pengaduan</option>
                <option value="fasilitas">Hanya Fasilitas</option>
            </select>
        </div>

        <div>
            <label for="{{ $uid }}_jenis">Jenis Fasilitas</label>
            <select id="{{ $uid }}_jenis">
                <option value="">-- Semua Jenis --</option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="{{ $uid }}_status">Status Laporan</label>
            <select id="{{ $uid }}_status">
                <option value="">-- Semua Status --</option>
                @foreach ($statusLabels as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="{{ $uid }}_dusun">Dusun</label>
            <select id="{{ $uid }}_dusun">
                <option value="">-- Semua Dusun --</option>
                @foreach ($dusunList as $dusun)
                    <option value="{{ $dusun->id }}">{{ $dusun->nama_dusun }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="{{ $uid }}_rt">RT</label>
            <select id="{{ $uid }}_rt">
                <option value="">-- Semua RT --</option>
                @foreach ($rtList as $rt)
                    <option value="{{ $rt->id }}">{{ $rt->dusun->nama_dusun ?? '-' }} / RT {{ $rt->nomor_rt }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div id="{{ $uid }}_fallback" class="map-fallback-alert">
        Tile peta OpenStreetMap gagal dimuat (periksa koneksi internet). Marker data tetap diproses pada layer peta.
    </div>

    <div id="{{ $uid }}_map" class="leaflet-viewer-box"></div>

    <div class="map-legend">
        <strong>Legenda Status Pengaduan:</strong>
        <span class="legend-item"><span class="legend-swatch" style="background: #eab308;"></span> Diterima / Verifikasi</span>
        <span class="legend-item"><span class="legend-swatch" style="background: #2563eb;"></span> Terverifikasi</span>
        <span class="legend-item"><span class="legend-swatch" style="background: #f97316;"></span> Proses Penanganan</span>
        <span class="legend-item"><span class="legend-swatch" style="background: #16a34a;"></span> Selesai</span>
        <span class="legend-item"><span class="legend-swatch" style="background: #dc2626;"></span> Ditolak</span>
        <span class="legend-item"><span class="legend-swatch" style="background: #0f766e; border-radius: 2px;"></span> Marker Fasilitas (sesuai jenis)</span>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const mapEl = document.getElementById('{{ $uid }}_map');
        const fallbackEl = document.getElementById('{{ $uid }}_fallback');
        const layerSelect = document.getElementById('{{ $uid }}_layer');
        const jenisSelect = document.getElementById('{{ $uid }}_jenis');
        const statusSelect = document.getElementById('{{ $uid }}_status');
        const dusunSelect = document.getElementById('{{ $uid }}_dusun');
        const rtSelect = document.getElementById('{{ $uid }}_rt');

        const fasilitasData = @json($fasilitasMarkers);
        const pengaduanData = @json($pengaduanMarkers);

        if (typeof L === 'undefined') {
            if (fallbackEl) fallbackEl.style.display = 'block';
            if (mapEl) mapEl.style.display = 'none';
            return;
        }

        const statusColors = {
            diterima: '#eab308',
            verifikasi_rt: '#eab308',
            verifikasi_kadus: '#eab308',
            terverifikasi: '#2563eb',
            diproses: '#f97316',
            selesai: '#16a34a',
            ditolak: '#dc2626',
        };

        const centerLat = {{ (float) config('laporfas.map_center.lat', -3.7600218) }};
        const centerLng = {{ (float) config('laporfas.map_center.lng', 114.7669410) }};
        const centerZoom = {{ (int) config('laporfas.map_center.zoom', 15) }};
        const minLat = {{ (float) config('laporfas.map_bounds.min_lat', -3.8300000) }};
        const maxLat = {{ (float) config('laporfas.map_bounds.max_lat', -3.6900000) }};
        const minLng = {{ (float) config('laporfas.map_bounds.min_lng', 114.7000000) }};
        const maxLng = {{ (float) config('laporfas.map_bounds.max_lng', 114.8350000) }};
        const minZoom = {{ (int) config('laporfas.map_bounds.min_zoom', 13) }};
        @php
            $viewerGeoRel = config('laporfas.map_bounds.geojson_path', 'geo/desa-panggung.geojson');
            $viewerGeoUrl = ($viewerGeoRel && file_exists(public_path($viewerGeoRel))) ? asset($viewerGeoRel) : null;
        @endphp
        const geojsonUrl = @json($viewerGeoUrl);

        const areaBounds = L.latLngBounds([minLat, minLng], [maxLat, maxLng]);
        const map = L.map(mapEl, {
            maxBounds: areaBounds,
            maxBoundsViscosity: 0.85,
            minZoom: minZoom,
        }).setView([centerLat, centerLng], centerZoom);

        if (geojsonUrl) {
            fetch(geojsonUrl)
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (geo) {
                    if (!geo) return;
                    const layer = L.geoJSON(geo, {
                        interactive: false,
                        style: {
                            color: '#0F5132',
                            weight: 2,
                            fillColor: '#10B981',
                            fillOpacity: 0.06,
                        },
                    }).addTo(map);
                    if (layer.getBounds().isValid()) {
                        map.setMaxBounds(layer.getBounds().pad(0.15));
                    }
                })
                .catch(function () {});
        }
        const tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
        });
        tileLayer.on('tileerror', function () {
            if (fallbackEl) fallbackEl.style.display = 'block';
        });
        tileLayer.addTo(map);

        const markersLayer = L.layerGroup().addTo(map);

        function esc(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderMarkers() {
            markersLayer.clearLayers();

            const showLayer = layerSelect.value;
            const jenisId = jenisSelect.value;
            const status = statusSelect.value;
            const dusunId = dusunSelect.value;
            const rtId = rtSelect.value;

            const bounds = [];

            if (showLayer === 'semua' || showLayer === 'fasilitas') {
                fasilitasData.forEach(function (item) {
                    if (jenisId && String(item.jenis_fasilitas_id) !== jenisId) return;
                    if (dusunId && String(item.dusun_id) !== dusunId) return;
                    if (rtId && String(item.rt_id) !== rtId) return;

                    const marker = L.circleMarker([item.latitude, item.longitude], {
                        radius: 8,
                        color: '#0f172a',
                        weight: 1.5,
                        fillColor: item.warna_marker || '#0f766e',
                        fillOpacity: 0.9,
                    });

                    marker.bindPopup(
                        '<div style="min-width:200px;font-size:13px;">' +
                            '<strong>' + esc(item.kode_fasilitas) + ' — ' + esc(item.nama_fasilitas) + '</strong><br>' +
                            '<span>Jenis: ' + esc(item.nama_jenis) + '</span><br>' +
                            '<span>Wilayah: ' + esc(item.wilayah) + '</span><br>' +
                            '<span>Kondisi Awal: <strong>' + esc(item.kondisi_awal) + '</strong></span><br>' +
                            '<small>' + esc(item.alamat_lokasi) + '</small>' +
                        '</div>'
                    );

                    marker.addTo(markersLayer);
                    bounds.push([item.latitude, item.longitude]);
                });
            }

            if (showLayer === 'semua' || showLayer === 'pengaduan') {
                pengaduanData.forEach(function (item) {
                    if (jenisId && String(item.jenis_fasilitas_id) !== jenisId) return;
                    if (status && item.status !== status) return;
                    if (dusunId && String(item.dusun_id) !== dusunId) return;
                    if (rtId && String(item.rt_id) !== rtId) return;

                    const color = statusColors[item.status] || '#64748b';
                    const marker = L.circleMarker([item.latitude, item.longitude], {
                        radius: 9,
                        color: '#ffffff',
                        weight: 2,
                        fillColor: color,
                        fillOpacity: 0.95,
                    });

                    let photoHtml = '';
                    if (item.foto_url) {
                        photoHtml = '<div style="margin-top:6px;"><img src="' + esc(item.foto_url) + '" alt="Foto" style="width:100%;max-height:120px;object-fit:cover;border-radius:4px;"></div>';
                    }

                    marker.bindPopup(
                        '<div style="min-width:220px;font-size:13px;">' +
                            '<strong>Tiket: ' + esc(item.kode_tiket) + '</strong><br>' +
                            '<span>Jenis: ' + esc(item.nama_jenis) + '</span><br>' +
                            '<span>Status: <strong>' + esc(item.status_label) + '</strong></span><br>' +
                            '<span>Wilayah: ' + esc(item.wilayah) + '</span><br>' +
                            '<p style="margin:4px 0 0;">' + esc(item.ringkasan) + '</p>' +
                            photoHtml +
                        '</div>'
                    );

                    marker.addTo(markersLayer);
                    bounds.push([item.latitude, item.longitude]);
                });
            }

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [30, 30], maxZoom: 16 });
            }
        }

        [layerSelect, jenisSelect, statusSelect, dusunSelect, rtSelect].forEach(function (el) {
            el.addEventListener('change', renderMarkers);
        });

        renderMarkers();
    })();
</script>
@endpush
