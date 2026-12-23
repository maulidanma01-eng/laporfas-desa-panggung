<?php

return [
    'map_center' => [
        'lat' => (float) env('MAP_CENTER_LAT', -3.7600218),
        'lng' => (float) env('MAP_CENTER_LNG', 114.7669410),
        'zoom' => (int) env('MAP_CENTER_ZOOM', 15),
    ],
    'map_bounds' => [
        'min_lat' => (float) env('MAP_MIN_LAT', -3.7900000),
        'max_lat' => (float) env('MAP_MAX_LAT', -3.7300000),
        'min_lng' => (float) env('MAP_MIN_LNG', 114.7350000),
        'max_lng' => (float) env('MAP_MAX_LNG', 114.7900000),
        'min_zoom' => (int) env('MAP_MIN_ZOOM', 13),
        'geojson_path' => env('MAP_GEOJSON_PATH', 'geo/desa-panggung.geojson'),
        'strict_bounds_message' => 'Titik koordinat berada di luar batas wilayah Desa Panggung. Silakan pilih titik di dalam area kerja Desa Panggung atau klik Reset Pin.',
    ],
];
