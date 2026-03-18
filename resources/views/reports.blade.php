<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Amaia RMS - Reports</title>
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
      <div class="d-flex align-items-center ms-auto">
        <span class="me-3 d-none d-sm-inline">Hi, Admin</span>
        <button type="button" class="btn notification-btn me-2" id="notificationBtn" aria-label="Notifications" title="Notifications">
          <i class="bi bi-bell"></i>
          <span class="notification-dot" aria-hidden="true"></span>
        </button>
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
                      <nav class="nav flex-column gap-1">
      <a class="sidebar-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
      <a class="sidebar-link" href="/tenant"><i class="bi bi-people"></i><span>Tenants</span></a>
      <a class="sidebar-link" href="/owner"><i class="bi bi-person-badge"></i><span>Owners</span></a>
      <a class="sidebar-link" href="/units"><i class="bi bi-building"></i><span>Units</span></a>
      <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Reports</span></a>
    </nav>
    </div>
  </div>

  <div class="page-shell">
    <aside class="app-sidebar d-none d-lg-flex flex-column">
      <div class="sidebar-brand">Property Records</div>
                      <nav class="nav flex-column gap-1">
      <a class="sidebar-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
      <a class="sidebar-link" href="/tenant"><i class="bi bi-people"></i><span>Tenants</span></a>
      <a class="sidebar-link" href="/owner"><i class="bi bi-person-badge"></i><span>Owners</span></a>
      <a class="sidebar-link" href="/units"><i class="bi bi-building"></i><span>Units</span></a>
      <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Reports</span></a>
    </nav>
    </aside>

    <main class="content-wrapper">
      <div class="d-lg-none px-3 pt-3">
        <button class="btn btn-outline-success" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
          <i class="bi bi-list me-1"></i> Menu
        </button>
      </div>

      <div class="container-xl px-3 py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
          <div>
            <h2 class="mb-0 fw-bold text-success">Reports</h2>
            <div class="text-muted">Central hub for documents across Owners, Tenants, and Units.</div>
          </div>
        </div>

        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <ul class="nav nav-pills gap-2 flex-wrap mb-3" id="reportsTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="owners-tab" data-bs-toggle="pill" data-bs-target="#owners-pane" type="button" role="tab" aria-controls="owners-pane" aria-selected="true">
                  <i class="bi bi-person-badge me-1"></i> Owners
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="tenants-tab" data-bs-toggle="pill" data-bs-target="#tenants-pane" type="button" role="tab" aria-controls="tenants-pane" aria-selected="false">
                  <i class="bi bi-people me-1"></i> Tenants
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="units-tab" data-bs-toggle="pill" data-bs-target="#units-pane" type="button" role="tab" aria-controls="units-pane" aria-selected="false">
                  <i class="bi bi-building me-1"></i> Units
                </button>
              </li>
            </ul>

            <div class="tab-content" id="reportsTabContent">
              <div class="tab-pane fade show active" id="owners-pane" role="tabpanel" aria-labelledby="owners-tab">
                @include('reports.partials.docs-section', ['sectionId' => 'owners', 'title' => 'Owner Documents', 'categories' => ['all' => 'All Categories', 'ids' => 'IDs', 'contracts' => 'Contracts', 'receipts' => 'Receipts', 'photos' => 'Photos']])
              </div>
              <div class="tab-pane fade" id="tenants-pane" role="tabpanel" aria-labelledby="tenants-tab">
                @include('reports.partials.docs-section', ['sectionId' => 'tenants', 'title' => 'Tenant Documents', 'categories' => ['all' => 'All Categories', 'ids' => 'IDs', 'contracts' => 'Contracts', 'receipts' => 'Receipts', 'photos' => 'Photos']])
              </div>
              <div class="tab-pane fade" id="units-pane" role="tabpanel" aria-labelledby="units-tab">
                @include('reports.partials.docs-section', ['sectionId' => 'units', 'title' => 'Unit Documents', 'categories' => ['all' => 'All Categories', 'ownership' => 'Ownership', 'leases' => 'Leases', 'billing' => 'Billing', 'photos' => 'Photos']])
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script src="{{ asset('js/reports.js') }}"></script>
</body>
</html>








