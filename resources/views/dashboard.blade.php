<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Amaia RMS - Dashboard</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}" />
  <link rel="icon" type="image/x-icon" href="{{ asset('static/amaia_logo.png') }}">
  <style>
    @media (min-width: 992px) {
      html,
      body.dashboard-page {
        height: 100%;
        overflow: hidden;
      }

      .dashboard-page .page-shell {
        height: calc(100vh - 72px);
        min-height: calc(100vh - 72px);
        overflow: hidden;
      }

      .dashboard-page .content-wrapper {
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
      }

      .dashboard-page .content-wrapper > .container-xl {
        flex: 1;
        min-height: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
      }

      .dashboard-page .dashboard-summary > .d-flex {
        margin-bottom: 0.75rem !important;
      }

      .dashboard-page .dashboard-summary h2 {
        font-size: 2.25rem;
        line-height: 1.05;
        margin-bottom: 0.25rem !important;
      }

      .dashboard-page .dashboard-summary .text-muted {
        font-size: 1rem;
      }

      .dashboard-page .dashboard-summary .row.g-3.mb-4 {
        --bs-gutter-y: 0.65rem;
        margin-bottom: 0.65rem !important;
      }

      .dashboard-page .dashboard-summary .card {
        border-radius: 1rem !important;
      }

      .dashboard-page .dashboard-summary .card .card-body {
        padding: 0.95rem 1.05rem !important;
      }

      .dashboard-page .dashboard-summary .card .display-6 {
        font-size: 2rem;
      }

      .dashboard-page .dashboard-summary .card .text-uppercase {
        font-size: 0.75rem;
        letter-spacing: 0.02em;
      }

      .dashboard-page .dashboard-summary .card .small {
        font-size: 0.92rem;
      }

      .dashboard-page .dashboard-summary .card .rounded-3 {
        padding: 0.4rem !important;
      }

      .dashboard-page .dashboard-summary + .row.g-3 {
        flex: 1;
        min-height: 0;
      }

      .dashboard-page .dashboard-summary + .row.g-3 > .col-12 {
        height: 100%;
        min-height: 0;
        display: flex;
      }

      .dashboard-page .dashboard-summary + .row.g-3 .card {
        flex: 1;
        min-height: 0;
        border-radius: 1rem !important;
      }

      .dashboard-page .dashboard-summary + .row.g-3 .card-body {
        display: flex;
        flex-direction: column;
        min-height: 0;
        padding: 0.95rem 1.05rem !important;
      }

      .dashboard-page .activity-list {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding-right: 0.45rem;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: rgba(120, 120, 120, 0.9) rgba(0, 0, 0, 0.08);
      }

      .dashboard-page .activity-list .list-group-item {
        padding-top: 0.55rem !important;
        padding-bottom: 0.55rem !important;
      }

      .dashboard-page .activity-list::-webkit-scrollbar {
        width: 8px;
      }

      .dashboard-page .activity-list::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.08);
        border-radius: 999px;
      }

      .dashboard-page .activity-list::-webkit-scrollbar-thumb {
        background: rgba(120, 120, 120, 0.9);
        border-radius: 999px;
      }

      .dashboard-page .activity-list::-webkit-scrollbar-thumb:hover {
        background: rgba(100, 100, 100, 1);
      }
    }
  </style>
</head>
<body class="bg-light dashboard-page">
  <nav class="navbar navbar-expand-lg navbar-light navbar-gradient">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center">
        <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" height="44" class="d-inline-block align-text-top me-2">
      </a>
            <div class="d-flex align-items-center ms-auto">
        <button type="button" class="btn notification-btn" id="notificationBtn" aria-label="Notifications" title="Notifications">
          <i class="bi bi-bell"></i>
          <span class="notification-dot" aria-hidden="true"></span>
        </button>
        <a href="{{ route('settings.index') }}" class="btn settings-shortcut-btn ms-2" aria-label="Settings" title="Settings">
          <i class="bi bi-gear-fill"></i>
        </a>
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
        <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Reports</span></a>        <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
      </nav>
    </div>
  </div>

  <div class="page-shell">
    <aside class="app-sidebar d-none d-lg-flex flex-column">
      <div class="sidebar-brand">Property Records</div>
<nav class="nav flex-column p-3 gap-1">
        <a class="sidebar-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
        <a class="sidebar-link" href="{{ route('tenant.index') }}"><i class="bi bi-people"></i><span>Tenants</span></a>
        <a class="sidebar-link" href="{{ route('owner.index') }}"><i class="bi bi-person-badge"></i><span>Owners</span></a>
        <a class="sidebar-link" href="{{ route('units.index') }}"><i class="bi bi-building"></i><span>Units</span></a>
        <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Reports</span></a>        <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
      </nav>
      <div class="sidebar-account dropdown dropup mt-auto">
        <button
          class="btn sidebar-account-toggle dropdown-toggle d-flex align-items-center gap-3 text-start"
          type="button"
          id="sidebarAccountDropdown"
          data-bs-toggle="dropdown"
          aria-expanded="false"
        >
          <div class="sidebar-account-avatar d-flex align-items-center justify-content-center">
            {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
          </div>
          <div class="sidebar-account-meta">
            <div class="sidebar-account-name">{{ auth()->user()?->name ?? 'Admin' }}</div>
            <div class="sidebar-account-role">Admin Account</div>
          </div>
        </button>
        <ul class="dropdown-menu sidebar-account-menu" aria-labelledby="sidebarAccountDropdown">
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-right"></i><span>Logout</span>
              </button>
            </form>
          </li>
        </ul>
      </div>    </aside>

    <main class="content-wrapper">
      <div class="d-lg-none px-3 pt-3">
        <button class="btn btn-outline-success" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
          <i class="bi bi-list me-1"></i> Menu
        </button>
      </div>

      <div class="container-xl px-3 py-4">
  <div class="dashboard-summary">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
      <div>
        <h2 class="mb-1 fw-bold">Overview Dashboard</h2>
        <div class="text-muted">Operational insights and system telemetry for the current cycle.</div>
      </div>

  </div>

    <div class="row g-3 mb-4">
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4">
            <div class="d-flex align-items-start justify-content-between mb-3">
              <div class="text-uppercase text-muted small fw-semibold">Total Tenants</div>
              <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 d-inline-flex">
                <i class="bi bi-people" aria-hidden="true"></i>
              </div>
            </div>

            <div class="display-6 fw-bold lh-1">
              <span id="dashTenants">{{ number_format((int) $tenantCount) }}</span>
            </div>

          <div class="small text-success mt-2">
            <i class="bi bi-graph-up me-1" aria-hidden="true"></i>
            <span>&mdash;</span>
          </div>
        </div>
      </div>
    </div>

      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4">
            <div class="d-flex align-items-start justify-content-between mb-3">
              <div class="text-uppercase text-muted small fw-semibold">Total Owners</div>
              <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 d-inline-flex">
                <i class="bi bi-person-badge" aria-hidden="true"></i>
              </div>
            </div>

            <div class="display-6 fw-bold lh-1">
              <span id="dashOwners">{{ number_format((int) $ownerCount) }}</span>
            </div>

            <div class="small text-muted mt-2">
              <span>Stable performance</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden">
          <div class="position-absolute top-0 end-0 h-100" style="width: 4px; background: rgba(47, 141, 63, 0.9);"></div>
          <div class="card-body p-4">
            <div class="d-flex align-items-start justify-content-between mb-3">
              <div class="text-uppercase text-muted small fw-semibold">Occupancy Rate</div>
              <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 d-inline-flex">
                <i class="bi bi-bar-chart" aria-hidden="true"></i>
              </div>
            </div>

          <div class="display-6 fw-bold lh-1">
            <span id="dashOccupancyRate">&mdash;</span>
          </div>

            <div class="small text-success mt-2">
              <i class="bi bi-bullseye me-1" aria-hidden="true"></i>
              <span>Target: 95%</span>
            </div>

            <div class="small text-muted mt-2">
              <span id="dashOccupied">0</span> occupied / <span id="dashVacant">0</span> vacant
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-12">
      <div class="card border-0 shadow-sm rounded-4 activity-card">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h5 class="mb-0 fw-semibold">Recent Activity</h5>
            <span class="small text-success fw-semibold">Showing 3 visible &middot; {{ $activityCount }} total events</span>
          </div>

          @if ($recentActivities->isEmpty())
            <div class="text-center py-5 text-muted">
              <i class="bi bi-clock-history fs-1 d-block mb-2 text-success opacity-50" aria-hidden="true"></i>
              <div class="fw-semibold">No activity yet</div>
              <div class="small">Recent events will appear here.</div>
            </div>
          @else
            <div class="list-group list-group-flush activity-list">
              @foreach ($recentActivities as $activity)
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
                <div class="list-group-item border-0 px-0 py-3">
                  <div class="d-flex align-items-start gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 d-inline-flex mt-1">
                      <i class="bi {{ $iconMap[$activity->event_type] ?? 'bi-clock-history' }}" aria-hidden="true"></i>
                    </div>
                    <div class="flex-grow-1">
                      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="fw-semibold">{{ $activity->title }}</div>
                        <div class="small text-muted activity-time-absolute" data-created-at="{{ $activity->created_at?->toIso8601String() }}"></div>
                      </div>
                      @if ($activity->description)
                        <div class="text-muted small mt-1">{{ $activity->description }}</div>
                      @endif
                      <div class="small text-muted mt-1">
                        {{ $activity->user?->name ?? 'System' }} ? <span class="activity-time-relative" data-created-at="{{ $activity->created_at?->toIso8601String() }}"></span>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

            @if ($activityCount > 0)
              <div class="text-center mt-3">
                <a href="{{ route('activity.index') }}" class="btn btn-outline-success px-4 rounded-3">View more</a>
              </div>
            @endif
          @endif
        </div>
      </div>
    </div>

  </div>
</div>
    </main>
  </div>

  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>

