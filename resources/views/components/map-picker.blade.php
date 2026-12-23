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
    $bounds = config('laporfas.map_bounds', []);
    $minLat = (float) ($bounds['min_lat'] ?? -3.7900000);
    $maxLat = (float) ($bounds['max_lat'] ?? -3.7300000);
    $minLng = (float) ($bounds['min_lng'] ?? 114.7350000);
    $maxLng = (float) ($bounds['max_lng'] ?? 114.7900000);
    $minZoom = (int) ($bounds['min_zoom'] ?? 13);
    $strictMessage = $bounds['strict_bounds_message'] ?? 'Titik koordinat berada di luar batas wilayah Desa Panggung.';
    $geojsonRel = $bounds['geojson_path'] ?? 'geo/desa-panggung.geojson';
    $geojsonUrl = ($geojsonRel && file_exists(public_path($geojsonRel))) ? asset($geojsonRel) : null;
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
            .map-bounds-alert {
                display: none;
                margin-top: 0.65rem;
                padding: 0.7rem 0.9rem;
                border-radius: 0.45rem;
                background: #fee2e2;
                color: #991b1b;
                border: 1px solid #f87171;
                font-size: 0.85rem;
                font-weight: 600;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @endpush
@endonce

<div class="map-picker-wrapper" data-map-picker="{{ $uid }}">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.65rem;">
        <span style="font-size: 0.875rem; color: #52635A;">
            Klik pada peta atau geser pin di dalam garis batas wilayah Desa Panggung.
        </span>
        <button type="button" id="{{ $uid }}_reset" class="btn btn-secondary btn-sm">Reset Pin ke Desa Panggung</button>
    </div>

    <div id="{{ $uid }}_map" class="leaflet-picker-box"></div>

    <div id="{{ $uid }}_fallback" class="map-fallback-alert">
        Peta OpenStreetMap tidak dapat dimuat (periksa koneksi internet). Anda tetap dapat mengisi koordinat Latitude dan Longitude secara manual di dalam batas Desa Panggung.
    </div>

    <div id="{{ $uid }}_bounds_alert" class="map-bounds-alert" role="alert">
        {{ $strictMessage }}
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-top: 0.85rem;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="{{ $uid }}_lat">Latitude</label>
            <input
                id="{{ $uid }}_lat"
                type="text"
                inputmode="decimal"
                name="{{ $latName }}"
                value="{{ $initialLatValue }}"
                @if ($required) required @endif
            >
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label for="{{ $uid }}_lng">Longitude</label>
            <input
                id="{{ $uid }}_lng"
                type="text"
                inputmode="decimal"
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
        const boundsAlertEl = document.getElementById('{{ $uid }}_bounds_alert');
        const isRequired = {{ $required ? 'true' : 'false' }};

        const defaultLat = {{ $centerLat }};
        const defaultLng = {{ $centerLng }};
        const defaultZoom = {{ $centerZoom }};
        const minLat = {{ $minLat }};
        const maxLat = {{ $maxLat }};
        const minLng = {{ $minLng }};
        const maxLng = {{ $maxLng }};
        const minZoom = {{ $minZoom }};
        const geojsonUrl = @json($geojsonUrl);

        let boundaryPolygons = [];

        function normalizeCoord(raw) {
            return parseFloat(String(raw ?? '').trim().replace(',', '.'));
        }

        function pointInRing(lat, lng, ring) {
            let inside = false;
            for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
                const xi = ring[i][0], yi = ring[i][1];
                const xj = ring[j][0], yj = ring[j][1];
                const intersect = ((yi > lat) !== (yj > lat)) && (lng < ((xj - xi) * (lat - yi)) / (yj - yi) + xi);
                if (intersect) inside = !inside;
            }
            return inside;
        }

        function pointInPolygon(lat, lng) {
            if (boundaryPolygons.length === 0) return true;
            return boundaryPolygons.some(function (rings) {
                if (!rings || rings.length === 0) return false;
                if (!pointInRing(lat, lng, rings[0])) return false;
                for (let h = 1; h < rings.length; h++) {
                    if (pointInRing(lat, lng, rings[h])) return false;
                }
                return true;
            });
        }

        function isWithinBounds(lat, lng) {
            if (Number.isNaN(lat) || Number.isNaN(lng)) return false;
            if (lat < minLat || lat > maxLat || lng < minLng || lng > maxLng) return false;
            return pointInPolygon(lat, lng);
        }

        function showBoundsWarning(show) {
            if (boundsAlertEl) boundsAlertEl.style.display = show ? 'block' : 'none';
        }

        function updateInputs(lat, lng) {
            latInput.value = Number(lat).toFixed(7);
            lngInput.value = Number(lng).toFixed(7);
        }

        const initialLat = normalizeCoord(latInput.value);
        const initialLng = normalizeCoord(lngInput.value);
        const hasInitial = isWithinBounds(initialLat, initialLng);

        let lastValidLat = hasInitial ? initialLat : defaultLat;
        let lastValidLng = hasInitial ? initialLng : defaultLng;

        let map = null;
        let marker = null;

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                lastValidLat = defaultLat;
                lastValidLng = defaultLng;
                showBoundsWarning(false);
                updateInputs(defaultLat, defaultLng);
                if (marker && map) {
                    marker.setLatLng([defaultLat, defaultLng]);
                    map.setView([defaultLat, defaultLng], defaultZoom);
                }
            });
        }

        const parentForm = latInput.closest('form');
        if (parentForm) {
            parentForm.addEventListener('submit', function (e) {
                const rawLat = String(latInput.value ?? '').trim();
                const rawLng = String(lngInput.value ?? '').trim();
                if (!isRequired && rawLat === '' && rawLng === '') return;

                const lat = normalizeCoord(rawLat);
                const lng = normalizeCoord(rawLng);
                if (!isWithinBounds(lat, lng)) {
                    e.preventDefault();
                    showBoundsWarning(true);
                    latInput.focus();
                }
            });
        }

        if (typeof L === 'undefined') {
            if (fallbackEl) fallbackEl.style.display = 'block';
            if (mapEl) mapEl.style.display = 'none';
            return;
        }

        const areaBounds = L.latLngBounds([minLat, minLng], [maxLat, maxLng]);
        map = L.map(mapEl, {
            maxBounds: areaBounds,
            maxBoundsViscosity: 0.9,
            minZoom: minZoom,
        }).setView([lastValidLat, lastValidLng], defaultZoom);

        const tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
        });

        tileLayer.on('tileerror', function () {
            if (fallbackEl) fallbackEl.style.display = 'block';
        });
        tileLayer.addTo(map);

        const refRect = L.rectangle(areaBounds, {
            interactive: false,
            color: '#0F5132',
            weight: 1.5,
            dashArray: '6 4',
            fillColor: '#10B981',
            fillOpacity: 0.05,
        }).addTo(map);

        if (geojsonUrl) {
            fetch(geojsonUrl)
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (geo) {
                    if (!geo) return;
                    map.removeLayer(refRect);
                    const layer = L.geoJSON(geo, {
                        interactive: false,
                        style: {
                            color: '#0F5132',
                            weight: 2,
                            fillColor: '#10B981',
                            fillOpacity: 0.08,
                        },
                    }).addTo(map);

                    const features = geo.type === 'FeatureCollection' ? geo.features : [geo];
                    features.forEach(function (f) {
                        const geom = f.geometry || f;
                        if (!geom) return;
                        if (geom.type === 'Polygon') boundaryPolygons.push(geom.coordinates);
                        if (geom.type === 'MultiPolygon') geom.coordinates.forEach(function (p) { boundaryPolygons.push(p); });
                    });
                    if (layer.getBounds().isValid()) {
                        map.setMaxBounds(layer.getBounds().pad(0.1));
                    }
                })
                .catch(function () {});
        }

        marker = L.marker([lastValidLat, lastValidLng], { draggable: true }).addTo(map);

        function applyCandidate(lat, lng, panMap) {
            if (!isWithinBounds(lat, lng)) {
                showBoundsWarning(true);
                marker.setLatLng([lastValidLat, lastValidLng]);
                updateInputs(lastValidLat, lastValidLng);
                return;
            }
            showBoundsWarning(false);
            lastValidLat = lat;
            lastValidLng = lng;
            marker.setLatLng([lat, lng]);
            updateInputs(lat, lng);
            if (panMap) map.panTo([lat, lng]);
        }

        map.on('click', function (e) {
            applyCandidate(e.latlng.lat, e.latlng.lng, false);
        });

        marker.on('dragend', function () {
            const pos = marker.getLatLng();
            applyCandidate(pos.lat, pos.lng, false);
        });

        function syncFromInputs() {
            const rawLat = String(latInput.value ?? '').trim();
            const rawLng = String(lngInput.value ?? '').trim();
            if (!isRequired && rawLat === '' && rawLng === '') {
                showBoundsWarning(false);
                return;
            }
            const lat = normalizeCoord(rawLat);
            const lng = normalizeCoord(rawLng);
            if (Number.isNaN(lat) || Number.isNaN(lng)) {
                showBoundsWarning(true);
                return;
            }
            applyCandidate(lat, lng, true);
        }

        latInput.addEventListener('change', syncFromInputs);
        lngInput.addEventListener('change', syncFromInputs);
    })();
</script>
@endpush
