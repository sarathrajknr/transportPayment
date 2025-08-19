@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Test /</span> MapTiler</h4>

    <div class="card">
        <div class="card-body">
            <button class="btn btn-primary mb-3"
                onclick='renderMap({!! json_encode([
                    ["title" => "Point A", "latitude" => 11.935848, "longitude" => 75.353385],
                    ["title" => "Point B", "latitude" => 12.037171, "longitude" => 75.359258],
                ]) !!})'>
                Show Test Map
            </button>

            <div class="map-container" style="position: relative;">
                <div id="map" style="height: 500px; width: 100%; z-index: 10;"></div>
                <div id="map-loading"
                     style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
                            display: none; z-index: 20;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
@endpush

@push('custom-scripts')
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    let leafletMap = null;
    let leafletMarkers = [];
    let leafletPolylines = [];

    function showLoading(show) {
        document.getElementById('map-loading').style.display = show ? 'block' : 'none';
    }

    function renderMap(points) {
        showLoading(true);

        if (!points || !Array.isArray(points) || !points.length) {
            console.error('Invalid or empty points data');
            showLoading(false);
            return;
        }

        const validPoints = points.filter(p =>
            !isNaN(parseFloat(p.latitude)) && !isNaN(parseFloat(p.longitude))
        );

        if (!validPoints.length) {
            console.error('No valid points to render');
            showLoading(false);
            return;
        }

        const center = [parseFloat(validPoints[0].latitude), parseFloat(validPoints[0].longitude)];

        // Init map
        if (!leafletMap) {
            leafletMap = L.map('map', {
                zoomControl: true,
                attributionControl: true
            }).setView(center, 10);

            // ✅ Replace OpenStreetMap with MapTiler
            L.tileLayer('https://api.maptiler.com/maps/streets/{z}/{x}/{y}.png?key=kckspSw2ikaxgpGxfDxS', {
                attribution: '&copy; <a href="https://www.maptiler.com/copyright/">MapTiler</a>',
                tileSize: 512,
                zoomOffset: -1
            }).addTo(leafletMap).on('tileload', () => {
                showLoading(false);
            }).on('tileerror', (e) => {
                console.warn('Tile loading error:', e);
                showLoading(false);
            });

            window.addEventListener('resize', () => leafletMap.invalidateSize());
        } else {
            leafletMap.setView(center, 10);
        }

        // Clear old markers
        leafletMarkers.forEach(marker => leafletMap.removeLayer(marker));
        leafletMarkers = [];

        leafletPolylines.forEach(line => leafletMap.removeLayer(line));
        leafletPolylines = [];

        // Add new markers
        validPoints.forEach(point => {
            const lat = parseFloat(point.latitude);
            const lng = parseFloat(point.longitude);
            const marker = L.marker([lat, lng])
                .addTo(leafletMap)
                .bindPopup(`<strong>${point.title}</strong>`);
            leafletMarkers.push(marker);
        });

        // Draw polyline
        if (validPoints.length > 1) {
            const coords = validPoints.map(p => [parseFloat(p.latitude), parseFloat(p.longitude)]);
            const polyline = L.polyline(coords, {
                color: 'blue',
                weight: 3,
                opacity: 0.7
            }).addTo(leafletMap);
            leafletPolylines.push(polyline);
        }

        // Ensure render
        setTimeout(() => {
            leafletMap.invalidateSize();
            showLoading(false);
        }, 200);
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderMap({!! json_encode([
            ["title" => "Point A", "latitude" => 11.935848, "longitude" => 75.353385],
            ["title" => "Point B", "latitude" => 12.037171, "longitude" => 75.359258],
        ]) !!});
    });
</script>
@endpush
