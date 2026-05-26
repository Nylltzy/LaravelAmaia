<!DOCTYPE html>
  <html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Amaia RMS - Reports</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}" />
  <link rel="icon" type="image/x-icon" href="{{ asset('static/amaia_logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/reports.css') }}" />
</head>
<body class="bg-light">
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
      <nav class="nav flex-column gap-1">
        <a class="sidebar-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
        <a class="sidebar-link" href="/tenant"><i class="bi bi-people"></i><span>Tenants</span></a>
        <a class="sidebar-link" href="/owner"><i class="bi bi-person-badge"></i><span>Owners</span></a>
        <a class="sidebar-link" href="/units"><i class="bi bi-building"></i><span>Units</span></a>
        <a class="sidebar-link active" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Unit Documentations</span></a>
        <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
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
        <a class="sidebar-link active" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Unit Documentations</span></a>
        <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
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
        <div class="mb-4">
          <h2 class="mb-1 fw-bold text-success"><i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>Unit Documentations</h2>
          <div class="text-muted">Central hub for documents across Units, Owners, and Tenants.</div>
        </div>

        <div class="card reports-card border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex flex-wrap align-items-end gap-3 mb-3">
              <div class="search-col grow">
                <label for="report-search" class="form-label text-muted small fw-semibold">Search</label>
                <div class="input-group">
                  <input type="search" class="form-control" id="report-search" placeholder="Search title or type" aria-label="Search reports" />
                  <button class="btn btn-outline-secondary" type="button" aria-label="Search">
                    <i class="bi bi-search"></i>
                  </button>
                </div>
              </div>
              <div class="filter-col">
                <label for="report-category" class="form-label text-muted small fw-semibold">Categories</label>
                <select class="form-select" id="report-category">
                  <option value="all">All Categories</option>
                  <option value="ownership">Ownership</option>
                  <option value="leases">Leases</option>
                  <option value="billing">Billing</option>
                </select>
              </div>
              <div class="filter-col">
                <label for="report-resident" class="form-label text-muted small fw-semibold">Resident Type</label>
                <select class="form-select" id="report-resident">
                  <option value="all">All Resident Types</option>
                  <option value="owner">Owner</option>
                  <option value="tenant">Tenant</option>
                </select>
              </div>
              <div class="filter-col">
                <label for="report-status" class="form-label text-muted small fw-semibold">Status</label>
                <select class="form-select" id="report-status">
                  <option value="all">All Statuses</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
              <div class="ms-auto">
                <button class="btn btn-success d-flex align-items-center gap-2 px-3" type="button" id="uploadBtn">
                  <i class="bi bi-upload"></i><span>Upload</span>
                </button>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table align-middle mb-0 reports-table">
                <thead class="table-light">
                  <tr>
                    <th scope="col">Tower</th>
                    <th scope="col">Unit Number</th>
                    <th scope="col">Resident Name</th>
                    <th scope="col">Resident Type</th>
                    <th scope="col" class="text-center">Status</th>
                    <th scope="col" class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody id="reports-table-body"></tbody>
              </table>
            </div>
            <div class="d-flex flex-column align-items-center gap-2 px-3 py-3 border-top bg-white">
              <div class="text-muted small text-center" id="reportPaginationSummary">Showing 0 reports</div>
              <nav aria-label="Reports pagination">
                <ul class="pagination pagination-sm mb-0" id="reportPagination"></ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Reports Documents Modal -->
  <div class="modal fade" id="reportsDocsModal" tabindex="-1" aria-labelledby="reportsDocsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title mb-0" id="reportsDocsLabel">Occupant Documents</h5>
            <div class="text-muted small" id="reportsDocsSub">Tower / Unit - Resident Type</div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <ul class="nav nav-pills gap-2 mb-3" id="reportsDocsTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="reports-current-tab" data-bs-toggle="pill" data-bs-target="#reportsCurrentPane" type="button" role="tab" aria-controls="reportsCurrentPane" aria-selected="true">Current Occupant</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="reports-history-tab" data-bs-toggle="pill" data-bs-target="#reportsHistoryPane" type="button" role="tab" aria-controls="reportsHistoryPane" aria-selected="false">Past Occupants</button>
            </li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade show active" id="reportsCurrentPane" role="tabpanel" aria-labelledby="reports-current-tab">
              <div id="reportsDocsList" class="list-group"></div>
            </div>
            <div class="tab-pane fade" id="reportsHistoryPane" role="tabpanel" aria-labelledby="reports-history-tab">
              <div id="reportsHistoryList" class="vstack gap-2"></div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Upload Report Modal -->
  <div class="modal fade" id="uploadReportModal" tabindex="-1" aria-labelledby="uploadReportLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form id="uploadReportForm" class="needs-validation" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="uploadReportLabel">Upload Report Documents</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">              <div class="col-md-6">
                <label for="uploadTowerSelect" class="form-label">Tower Number</label>
                <select class="form-select" id="uploadTowerSelect" required></select>
              </div>
              <div class="col-md-6">
                <label for="uploadUnitSelect" class="form-label">Unit Number</label>
                <select class="form-select" id="uploadUnitSelect" required></select>
              </div>
              <div class="col-md-6">
                <label for="uploadName" class="form-label">Resident Name</label>
                <input type="text" class="form-control" id="uploadName" list="uploadNameOptions" required>
                <datalist id="uploadNameOptions"></datalist>
                <input type="hidden" id="uploadResidentId">
              </div>
              <div class="col-md-6">
                <label for="uploadRole" class="form-label">Resident Type</label>
                <select class="form-select" id="uploadRole" required>
                  <option value="">Select type</option>
                  <option value="Owner">Owner</option>
                  <option value="Tenant">Tenant</option>
                </select>
              </div>
              <div class="col-12">
                <label for="uploadDocs" class="form-label">Documents</label>
                <input type="file" class="form-control" id="uploadDocs" multiple>
                <div class="form-text">Upload PDFs or images for this resident.</div>
              </div>
            </div>
            <div id="uploadError" class="mt-3"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Upload</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script>
    window.reportData = @json($reportData ?? []);
  </script>
  <script src="{{ asset('js/reports.js') }}"></script>
</body>
</html>


