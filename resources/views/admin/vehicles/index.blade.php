@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0">
          <span class="text-muted fw-light">Dashboard /</span> Vehicles
        </h4>
      </div>
      <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
        <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary">+ Add New</a>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <h5 class="card-header d-flex justify-content-between align-items-center">
        <span>Vehicles</span>
        <input type="text" id="vehicleSearch" class="form-control form-control-sm w-25" placeholder="Search...">
      </h5>
      <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Serial</th>
              <th>Type</th>
              <th>Bus No</th>
              <th>Registration No</th>
              <th>Driver</th>
              <th>Coordinator</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="vehicleAccordion">
            @foreach($vehicles as $vehicle)
              <tr class="vehicle-row">
                <td
                  @if($vehicle->type === 'Bus')
                    class="toggle-trigger"
                    style="cursor: pointer;"
                    data-bs-toggle="collapse"
                    data-bs-target="#expand-{{ $vehicle->id }}"
                    aria-expanded="false"
                    aria-controls="expand-{{ $vehicle->id }}"
                  @endif
                >
                  <span class="d-inline-flex align-items-center">
                    {{ $loop->iteration }}
                    @if($vehicle->type === 'Bus')
                      <i class="ti ti-chevron-right toggle-icon ms-2" id="icon-{{ $vehicle->id }}"></i>
                    @endif
                  </span>
                </td>
                <td>{{ $vehicle->type }}</td>
                <td>{{ $vehicle->busNo }}</td>
                <td>{{ $vehicle->registrationNo }}</td>
                <td>
                  Mr. {{ $vehicle->driver_name ?? 'N/A' }}<br>
                  @if($vehicle->driver_phone_number)
                    <a href="tel:{{ $vehicle->driver_phone_number }}" class="text-primary text-decoration-none">
                      <i class="fa-solid fa-phone"></i> {{ $vehicle->driver_phone_number }}
                    </a>
                  @else
                    -
                  @endif
                </td>
                <td>
                  Ms/Mr.{{ $vehicle->bus_coordinator_name ?? 'N/A' }}<br>
                  @if($vehicle->bus_coordinator_phone_number)
                    <a href="tel:{{ $vehicle->bus_coordinator_phone_number }}" class="text-primary text-decoration-none">
                      <i class="fa-solid fa-phone"></i> {{ $vehicle->bus_coordinator_phone_number }}
                    </a>
                  @else
                    -
                  @endif
                </td>
                <td>
                  <span class="badge bg-label-{{ $vehicle->status == 'active' ? 'success' : ($vehicle->status == 'maintenance' ? 'warning' : 'secondary') }}">
                    {{ ucfirst($vehicle->status) }}
                  </span>
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('admin.vehicles.edit', $vehicle->id) }}">
                        <i class="ti ti-pencil me-2"></i> Edit
                      </a>

                      @if($vehicle->type === 'Bus' && $vehicle->route && $vehicle->route->boardingPoints->count())
                        <button class="dropdown-item" type="button"
                          data-bs-toggle="modal"
                          data-bs-target="#mapModal"
                          onclick='showMap(@json($vehicle->route->boardingPoints->map(fn($p) => [
                            "title" => $p->title,
                            "latitude" => $p->latitude,
                            "longitude" => $p->longitude
                          ])), "{{ $vehicle->route->title }}")'>
                          <i class="ti ti-map-pin me-2"></i> View Map
                        </button>

                        {{-- ✅ Live Location Button --}}
                        <a class="dropdown-item" href="#" onclick="showLiveLocation({{ $vehicle->id }})">
                          <i class="ti ti-location me-2"></i> Current Location
                        </a>

                      @endif

                      <form action="{{ route('admin.vehicles.destroy', $vehicle->id) }}" method="POST" onsubmit="return confirm('Delete this vehicle?')">
                        @csrf
                        @method('DELETE')
                        <button class="dropdown-item text-danger" type="submit">
                          <i class="ti ti-trash me-2"></i> Delete
                        </button>
                        <a class="dropdown-item" href="{{ route('admin.vehicles.show', $vehicle->id) }}">
                          <i class="ti ti-info-circle me-2"></i> More Details..
                        </a>
                      </form>
                    </div>
                  </div>
                </td>
              </tr>

              @if($vehicle->type === 'Bus')
                <tr>
                  <td colspan="8" class="p-0 border-0">
                    <div class="collapse" id="expand-{{ $vehicle->id }}" data-bs-parent="#vehicleAccordion">
                      <div class="p-3 custom-bg border-top">
                        <span class="fw-semibold text-muted">Route</span>
                        <span class="text-dark">{{ $vehicle->route->title ?? 'N/A' }}</span>
                        <br><br>
                        <span class="fw-semibold text-muted">Boarding Points</span>
                        @if($vehicle->route && $vehicle->route->boardingPoints->count())
                          <div class="mt-2 d-flex flex-wrap align-items-center gap-2">
                            @foreach($vehicle->route->boardingPoints as $point)
                              <span class="boarding-badge-dark">{{ $point->title }}</span>
                            @endforeach
                          </div>
                        @else
                          <div class="text-muted mt-2">No boarding points assigned</div>
                        @endif
                      </div>
                    </div>
                  </td>
                </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

{{-- Map Modal --}}
<div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="mapModalLabel">Route Map</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="map" style="height: 500px; width: 100%; position: relative;"></div>
      </div>
    </div>
  </div>
</div>

{{-- ✅ Current Location Modal (new) --}}
<div class="modal fade" id="liveLocationModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Live Location</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="liveMap" style="height: 500px;"></div>
        <p id="gpsStatusText" class="text-muted text-center mt-3"></p>
      </div>
    </div>
  </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
  .boarding-badge-dark {
    background-color: rgba(94, 90, 219, 0.1);
    border-radius: 999px;
    padding: 0.35em 0.75em;
    font-size: 0.85rem;
    font-weight: 500;
  }

  .toggle-icon {
    transition: transform 0.3s ease;
  }

  .rotate {
    transform: rotate(-90deg);
  }

  .custom-bg {
    background-color: #fcfcfe;
  }

  #map, #liveMap {
    height: 500px;
    width: 100%;
    min-height: 300px;
  }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  document.querySelectorAll('.copy-phone').forEach(el => {
    el.addEventListener('click', () => {
      navigator.clipboard.writeText(el.textContent.trim());
    });
  });

  document.getElementById('vehicleSearch').addEventListener('input', function () {
    const val = this.value.toLowerCase();
    document.querySelectorAll('.vehicle-row').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
  });

  document.querySelectorAll('.toggle-trigger').forEach(trigger => {
    const icon = trigger.querySelector('.toggle-icon');
    const collapseId = trigger.getAttribute('data-bs-target');
    const collapseEl = document.querySelector(collapseId);

    collapseEl.addEventListener('show.bs.collapse', () => {
      icon.classList.add('rotate');
    });

    collapseEl.addEventListener('hide.bs.collapse', () => {
      icon.classList.remove('rotate');
    });
  });

  let leafletMap = null;
  let leafletMarkers = [];
  let leafletPolylines = [];

  function showMap(points, routeTitle) {
    const modalEl = document.getElementById('mapModal');
    const mapContainer = document.getElementById('map');
    document.getElementById('mapModalLabel').textContent = routeTitle;
    mapContainer.innerHTML = "<div id='leaflet-inner' style='height: 100%; width: 100%'></div>";
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    modalEl.addEventListener('shown.bs.modal', function handler() {
      modalEl.removeEventListener('shown.bs.modal', handler);

      const validPoints = points.filter(p =>
        !isNaN(parseFloat(p.latitude)) && !isNaN(parseFloat(p.longitude))
      );

      if (!validPoints.length) return;

      const center = [parseFloat(validPoints[0].latitude), parseFloat(validPoints[0].longitude)];

      if (leafletMap) {
        leafletMap.remove();
        leafletMap = null;
      }

      leafletMap = L.map('leaflet-inner').setView(center, 12);

      L.tileLayer('https://api.maptiler.com/maps/streets/{z}/{x}/{y}.png?key=kckspSw2ikaxgpGxfDxS', {
        attribution: '&copy; <a href="https://www.maptiler.com">MapTiler</a>',
        maxZoom: 19
      }).addTo(leafletMap);

      validPoints.forEach(point => {
        const lat = parseFloat(point.latitude);
        const lng = parseFloat(point.longitude);
        const marker = L.marker([lat, lng]).addTo(leafletMap);
        marker.bindTooltip(point.title, {
          permanent: true,
          direction: 'top',
          offset: [0, -10],
          className: 'leaflet-tooltip-heading'
        });
        leafletMarkers.push(marker);
      });

      if (validPoints.length > 1) {
        const coords = validPoints.map(p => [parseFloat(p.latitude), parseFloat(p.longitude)]);
        const polyline = L.polyline(coords, { color: 'blue', weight: 3 }).addTo(leafletMap);
        leafletPolylines.push(polyline);
      }

      setTimeout(() => leafletMap.invalidateSize(), 200);
    });
  }
</script>

{{-- ✅ Live Location Script --}}
<script>
function showLiveLocation(vehicleId) {
  fetch(`/api/vehicle-locations?vehicle_id=${vehicleId}`)
    .then(res => res.json())
    .then(data => {
      const modalEl = document.getElementById('liveLocationModal');
      const mapDiv = document.getElementById('liveMap');
      const gpsText = document.getElementById('gpsStatusText');

      mapDiv.innerHTML = "<div id='leaflet-live-map' style='height: 100%; width: 100%'></div>";
      gpsText.innerText = '';

      const modal = new bootstrap.Modal(modalEl);
      modal.show();

      modalEl.addEventListener('shown.bs.modal', function handler() {
        modalEl.removeEventListener('shown.bs.modal', handler);

        if (!data || !data.latitude || !data.longitude) {
          gpsText.innerText = "Location not available.";
          return;
        }

        if (data.device_status === 'offline') {
          gpsText.innerText = "GPS device is currently offline.";
          return;
        }

        const lat = parseFloat(data.latitude);
        const lon = parseFloat(data.longitude);

        const map = L.map('leaflet-live-map').setView([lat, lon], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([lat, lon]).addTo(map).bindPopup("Bus Current Location").openPopup();
        map.invalidateSize();

        // ✅ Convert UTC to IST (Asia/Kolkata)
        const date = new Date(data.recorded_at);
        const formattedDate = `${(date.getDate()).toString().padStart(2, '0')}/${(date.getMonth() + 1).toString().padStart(2, '0')}/${date.getFullYear()} ${date.getHours().toString().padStart(2, '0')}:${date.getMinutes().toString().padStart(2, '0')}:${date.getSeconds().toString().padStart(2, '0')}`;
        gpsText.innerText = "Last updated: " + formattedDate;
      });
    });
}
</script>
@endpush