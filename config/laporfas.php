<?php

return [
    'map_center' => [
        'lat' => (float) env('MAP_CENTER_LAT', -3.7600218),
        'lng' => (float) env('MAP_CENTER_LNG', 114.7669410),
        'zoom' => (int) env('MAP_CENTER_ZOOM', 15),
    ],
];
