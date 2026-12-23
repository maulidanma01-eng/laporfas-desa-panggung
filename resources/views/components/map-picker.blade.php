@props([
    'latName' => 'latitude',
    'lngName' => 'longitude',
    'latValue' => null,
    'lngValue' => null,
    'required' => true,
    'defaultCenterLat' => null,
    'defaultCenterLng' => null,
    'defaultZoom' => null,
])

@php
    $uid = 'mp_' . \Illuminate\Support\Str::random(6);
    $centerLat = (float) ($defaultCenterLat ?? config('laporfas.map_center.lat', -3.7600218));
    $centerLng = (float) ($defaultCenterLng ?? config('laporfas.map_center.lng', 114.7669410));
    $centerZoom = (int) ($defaultZoom ?? config('laporfas.map_center.zoom', 15));
    $initialLatValue = $latValue ?? number_format($centerLat, 7, '.', '');
    $initialLngValue = $lngValue ?? number_format($centerLng, 7, '.', '');
@endphp

@once
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
        <style>
            .leaflet-picker-box {
                width: 100%;
                height: 320px;
                border-radius: 0.5rem;
                border: 1px solid #cbd5e1;
                background: #f1f5f9;
                z-index: 1;
            }
            .map-fallback-alert {
                display: none;
                margin-top: 0.65rem;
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

<div class="map-picker-wrapper" data-map-picker="{{ $uid }}">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.65rem;">
        <span style="font-size: 0.875rem; color: #475569;">
            Klik pada peta atau geser pin untuk memilih titik lokasi di Desa Panggung.
        </span>
        <button type="button" id="{{ $uid }}_reset" class="btn btn-secondary btn-sm">Reset Pin ke Desa Panggung</button>
    </div>

    <div id="{{ $uid }}_map" class="leaflet-picker-box"></div>

    <div id="{{ $uid }}_fallback" class="map-fallback-alert">
        Peta OpenStreetMap tidak dapat dimuat (periksa koneksi internet). Anda tetap dapat mengisi koordinat Latitude dan Longitude secara manual di bawah ini.
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-top: 0.85rem;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="{{ $uid }}_lat">Latitude</label>
            <input
                id="{{ $uid }}_lat"
                type="number"
                step="0.0000001"
                name="{{ $latName }}"
                value="{{ $initialLatValue }}"
                @if ($required) required @endif
            >
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label for="{{ $uid }}_lng">Longitude</label>
            <input
                id="{{ $uid }}_lng"
                type="number"
                step="0.0000001"
                name="{{ $lngName }}"
                value="{{ $initialLngValue }}"
                @if ($required) required @endif
            >
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const mapEl = document.getElementById('{{ $uid }}_map');
        const latInput = document.getElementById('{{ $uid }}_lat');
        const lngInput = document.getElementById('{{ $uid }}_lng');
        const resetBtn = document.getElementById('{{ $uid }}_reset');
        const fallbackEl = document.getElementById('{{ $uid }}_fallback');

        const defaultLat = {{ $centerLat }};
        const defaultLng = {{ $centerLng }};
        const defaultZoom = {{ $centerZoom }};

        function updateInputs(lat, lng) {
            latInput.value = Number(lat).toFixed(7);
            lngInput.value = Number(lng).toFixed(7);
        }

        let map = null;
        let marker = null;

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                updateInputs(defaultLat, defaultLng);
                if (marker && map) {
                    marker.setLatLng([defaultLat, defaultLng]);
                    map.setView([defaultLat, defaultLng], defaultZoom);
                }
            });
        }

        if (typeof L === 'undefined') {
            if (fallbackEl) fallbackEl.style.display = 'block';
            if (mapEl) mapEl.style.display = 'none';
            return;
        }

        const initialLat = parseFloat(latInput.value);
        const initialLng = parseFloat(lngInput.value);
        const hasInitial = !Number.isNaN(initialLat) && !Number.isNaN(initialLng);

        const startLat = hasInitial ? initialLat : defaultLat;
        const startLng = hasInitial ? initialLng : defaultLng;

        map = L.map(mapEl).setView([startLat, startLng], defaultZoom);
        const tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
        });

        tileLayer.on('tileerror', function () {
            if (fallbackEl) fallbackEl.style.display = 'block';
        });
        tileLayer.addTo(map);

        marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });

        marker.on('dragend', function () {
            const pos = marker.getLatLng();
            updateInputs(pos.lat, pos.lng);
        });

        function syncFromInputs() {
            const lat = parseFloat(latInput.value);
            const lng = parseFloat(lngInput.value);
            if (!Number.isNaN(lat) && !Number.isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                marker.setLatLng([lat, lng]);
                map.panTo([lat, lng]);
            }
        }

        latInput.addEventListener('change', syncFromInputs);
        lngInput.addEventListener('change', syncFromInputs);
    })();
</script>
@endpush
