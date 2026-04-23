<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Amaia RMS - Activity Logs</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}" />
  <link rel="icon" type="image/x-icon" href="{{ asset('static/amaia_logo.png') }}">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light navbar-gradient">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center">
        <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" height="44" class="d-inline-block align-text-top me-2">
      </a>
      <div class="d-flex align-items-center ms-auto"><button type="button" class="btn notification-btn me-2" id="notificationBtn" aria-label="Notifications" title="Notifications">
          <i class="bi bi-bell"></i>
          <span class="notification-dot" aria-hidden="true"></span>
        </button>

        <span class="me-3 d-none d-sm-inline">Hi, {{ auth()->user()?->name ?? 'Admin' }}</span>
        <div class="dropdown">
          <a class="btn p-0 border-0 bg-transparent dropdown-toggle d-flex align-items-center" href="#" role="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="rounded-circle bg-secondary text-white d-flex justify-content-center align-items-center" style="width:40px;height:40px;font-weight:600;">A</div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item d-flex align-items-center" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i><span>Settings</span></a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item d-flex align-items-center"><i class="bi bi-box-arrow-right me-2"></i><span>Logout</span></button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <div class="offcanvas offcanvas-start app-sidebar-offcanvas" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="mobileSidebarLabel">Property Records</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
      <nav class="nav flex-column p-3 gap-1">
        <a class="sidebar-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
        <a class="sidebar-link" href="{{ route('tenant.index') }}"><i class="bi bi-people"></i><span>Tenants</span></a>
        <a class="sidebar-link" href="{{ route('owner.index') }}"><i class="bi bi-person-badge"></i><span>Owners</span></a>
        <a class="sidebar-link" href="{{ route('units.index') }}"><i class="bi bi-building"></i><span>Units</span></a>
        <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Unit Documentations</span></a>        <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
      </nav>
    </div>
  </div>

  <div class="page-shell">
    <aside class="app-sidebar d-none d-lg-flex flex-column">
      <div class="sidebar-brand">Property Records</div>
      <nav class="nav flex-column gap-1">
        <a class="sidebar-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
        <a class="sidebar-link" href="{{ route('tenant.index') }}"><i class="bi bi-people"></i><span>Tenants</span></a>
        <a class="sidebar-link" href="{{ route('owner.index') }}"><i class="bi bi-person-badge"></i><span>Owners</span></a>
        <a class="sidebar-link" href="{{ route('units.index') }}"><i class="bi bi-building"></i><span>Units</span></a>
        <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Unit Documentations</span></a>        <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
      </nav>
    </aside>

    <main class="content-wrapper">
      <div class="d-lg-none px-3 pt-3">
        <button class="btn btn-outline-success" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
          <i class="bi bi-list me-1"></i> Menu
        </button>
      </div>

      <div class="container-xl px-3 py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
          <div>
            <h2 class="mb-1 fw-bold">Activity Logs</h2>
            <div class="text-muted">Complete system timeline with exact timestamps.</div>
          </div>

          <a href="{{ route('dashboard.index') }}" class="btn btn-outline-success px-4 py-2 rounded-3 shadow-sm">
            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Dashboard
          </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            @php
              $iconMap = [
                  'login' => 'bi-box-arrow-in-right',
                  'logout' => 'bi-box-arrow-right',
                  'owner_created' => 'bi-person-plus',
                  'owner_updated' => 'bi-pencil-square',
                  'owner_deleted' => 'bi-person-dash',
                  'tenant_created' => 'bi-people-fill',
                  'tenant_updated' => 'bi-pencil-square',
                  'tenant_deleted' => 'bi-person-x',
                  'documents_uploaded' => 'bi-file-earmark-arrow-up',
                  'settings_email_updated' => 'bi-envelope-check',
                  'settings_password_updated' => 'bi-shield-lock',
              ];
            @endphp

            @if ($activities->isEmpty())
              <div class="text-center py-5 text-muted">
                <i class="bi bi-clock-history fs-1 d-block mb-2 text-success opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold">No activity yet</div>
                <div class="small">Recent events will appear here.</div>
              </div>
            @else
              <div class="list-group list-group-flush">
                @foreach ($activities as $activity)
                  <div class="list-group-item border-0 px-0 py-3">
                    <div class="d-flex align-items-start gap-3">
                      <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 d-inline-flex mt-1">
                        <i class="bi {{ $iconMap[$activity->event_type] ?? 'bi-clock-history' }}" aria-hidden="true"></i>
                      </div>
                      <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                          <div class="fw-semibold">{{ $activity->title }}</div>
                          <div class="small text-muted">{{ $activity->created_at?->format('M d, Y h:i A') }}</div>
                        </div>
                        @if ($activity->description)
                          <div class="text-muted small mt-1">{{ $activity->description }}</div>
                        @endif
                        <div class="small text-muted mt-1">
                          {{ $activity->user?->name ?? 'System' }} · {{ $activity->created_at?->diffForHumans() }}
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>

              <div class="pt-3 d-flex justify-content-center">
                {{ $activities->links('pagination::bootstrap-5') }}
              </div>
            @endif
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
</body>
</html>
