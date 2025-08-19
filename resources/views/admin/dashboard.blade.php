@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <div class="row">
      <!-- Dashboard Title -->
      <div class="col-12 mb-0">
        <h4 class="fw-bold py-3 mb-4">Admin Dashboard</h4>
        <!-- Notifications Section -->
        <!-- <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Unread Notifications</h5>
                @if ($notifications->isNotEmpty())
                    <a href="#" class="btn btn-sm btn-outline-primary">Mark all as read</a> {{-- Optional: implement this later --}}
                @endif
                </div>
                <div class="card-body">
                @if ($notifications->isEmpty())
                    <p class="text-muted mb-0">🎉 No unread notifications.</p>
                @else
                    <ul class="list-group list-group-flush">
                    @foreach ($notifications as $notification)
                        <li class="list-group-item">
                        <strong>{{ $notification->data['title'] ?? 'No Title' }}</strong><br>
                        {{ $notification->data['message'] ?? 'No Message' }}
                        <span class="badge bg-warning float-end">Unread</span>
                        </li>
                    @endforeach
                    </ul>
                @endif
                </div>
            </div>
        </div> -->
        <div class="col-12 mb-4">
        <div class="card" id="notificationCard">
            <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Unread Notifications</h5>
            @if ($notifications->isNotEmpty())
                <a href="#" onclick="markAllNotificationsRead()" title="Mark all as read">
                <i class="bx bx-envelope-open text-white fs-4"></i>
                </a>

            @endif
            </div>

            <div class="card-body p-0">
            @if ($notifications->isEmpty())
                <p class="text-muted m-3">🎉 No unread notifications.</p>
            @else
                <ul id="notificationList" class="list-group list-group-flush" style="max-height: 240px; overflow-y: hidden; transition: max-height 0.3s ease;">
                @foreach ($notifications as $notification)
                    <li class="list-group-item small">
                    <strong>{{ $notification->data['title'] ?? 'No Title' }}</strong><br>
                    {{ $notification->data['message'] ?? 'No Message' }}
                    <span class="badge bg-warning float-end">Unread</span>
                    </li>
                @endforeach
                </ul>
                <div class="text-end p-2">
                <a href="javascript:void(0);" id="toggleNotifications" class="text-primary text-decoration-none small">View All</a>
                </div>
            @endif
            </div>
        </div>
        </div>


      </div>

      <!-- Card 1: Bus Routes -->
      <div class="col-12 col-xl-4 col-md-6 mb-4">
        <a href="{{ route('admin.routes.index') }}" class="text-decoration-none text-dark">
          <div class="card h-100 card-hover-zoom">
            <div class="card-body text-center">
              <h4 class="fw-semibold mb-3">Bus Routes</h4>
              <img class="img-fluid bounce-on-hover" src="{{ asset('assets/img/illustrations/route.png') }}" alt="Bus Routes" width="100" />
            </div>
          </div>
        </a>
      </div>

      <!-- Card 2: Vehicles -->
      <div class="col-12 col-xl-4 col-md-6 mb-4">
        <a href="{{ route('admin.vehicles.index') }}" class="text-decoration-none text-dark">
          <div class="card h-100 card-hover-zoom">
            <div class="card-body text-center">
              <h4 class="fw-semibold mb-3">Vehicles</h4>
              <img class="img-fluid bounce-on-hover" src="{{ asset('assets/img/temp/vehicles.png') }}" alt="Vehicles" width="100" />
            </div>
          </div>
        </a>
      </div>

      <!-- Card 3: Boarding Points -->
      <div class="col-12 col-xl-4 col-md-6 mb-4">
        <a href="{{ route('admin.boarding-points.index') }}" class="text-decoration-none text-dark">
          <div class="card h-100 card-hover-zoom">
            <div class="card-body text-center">
              <h4 class="fw-semibold mb-3">Boarding Points</h4>
              <img class="img-fluid bounce-on-hover" src="{{ asset('assets/img/temp/bus-stop.png') }}" alt="Boarding Points" width="100" />
            </div>
          </div>
        </a>
      </div>

      <!-- Card 4: Fee Groups -->
      <div class="col-12 col-xl-4 col-md-6 mb-4">
        <a href="{{ route('admin.fee-groups.index') }}" class="text-decoration-none text-dark">
          <div class="card h-100 card-hover-zoom">
            <div class="card-body text-center">
              <h4 class="fw-semibold mb-3">Fee Groups</h4>
              <img class="img-fluid bounce-on-hover" src="{{ asset('assets/img/illustrations/fees.png') }}" alt="Fee Groups" width="100" />
            </div>
          </div>
        </a>
      </div>

      <!-- Card 5: Academic Years -->
      <div class="col-12 col-xl-4 col-md-6 mb-4">
        <a href="{{ route('admin.academic-years.index') }}" class="text-decoration-none text-dark">
          <div class="card h-100 card-hover-zoom">
            <div class="card-body text-center">
              <h4 class="fw-semibold mb-3">Academic Years</h4>
              <img class="img-fluid bounce-on-hover" src="{{ asset('assets/img/illustrations/calendar.png') }}" alt="Academic Years" width="100" />
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>
</div>

<style>
  .card-hover-zoom {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .card-hover-zoom:hover {
    transform: scale(1.06);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }

  .bounce-on-hover {
    transition: transform 0.3s ease;
  }

  .bounce-on-hover:hover {
    transform: scale(1.1);
  }
</style>
@endsection
@push('scripts')
<script>
  // Toggle View All/Collapse Notifications
  document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggleNotifications');
    const list = document.getElementById('notificationList');
    let expanded = false;

    if (toggleBtn) {
      toggleBtn.addEventListener('click', function () {
        if (!expanded) {
          list.style.maxHeight = list.scrollHeight + 'px';
          toggleBtn.innerText = 'Collapse';
        } else {
          list.style.maxHeight = '240px';
          toggleBtn.innerText = 'View All';
        }
        expanded = !expanded;
      });
    }
  });

  // Mark All Notifications as Read
  function markAllNotificationsRead() {
    fetch("{{ route('admin.notifications.markAllAsRead') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": '{{ csrf_token() }}',
        "Content-Type": "application/json"
      }
    }).then(response => {
      if (response.ok) {
        window.location.reload(); // Refresh to reflect changes
      }
    });
  }
</script>
@endpush




{{-- Styles --}}
