<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Amaia RMS - Past Occupants</title>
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
        <a class="sidebar-link" href="{{ route('tenant.index') }}"><i class="bi bi-people"></i><span>Tenants</span></a>
        <a class="sidebar-link" href="{{ route('owner.index') }}"><i class="bi bi-person-badge"></i><span>Owners</span></a>
        <a class="sidebar-link" href="{{ route('units.index') }}"><i class="bi bi-building"></i><span>Units</span></a>
        <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Reports</span></a>
        <a class="sidebar-link active" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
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
        <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Reports</span></a>
        <a class="sidebar-link active" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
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
      </div>
    </aside>

    <main class="content-wrapper">
      <div class="d-lg-none px-3 pt-3">
        <button class="btn btn-outline-success" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
          <i class="bi bi-list me-1"></i> Menu
        </button>
      </div>

      <div class="container-xl px-3 py-4">
        <div class="mb-4">
          <h2 class="mb-1 fw-bold text-success"><i class="bi bi-clock-history me-2" aria-hidden="true"></i>Past Occupants</h2>
          <div class="text-muted">Historical occupancy records and archived tenancy data.</div>
        </div>

        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex flex-wrap align-items-end gap-3 mb-3">
              <div class="search-col grow">
                <label for="pastoccupants-search" class="form-label text-muted small fw-semibold">Search</label>
                <div class="input-group">
                  <input type="search" class="form-control" id="pastoccupants-search" placeholder="Search name, unit, or tower" aria-label="Search past occupants" />
                  <button class="btn btn-outline-secondary" type="button" aria-label="Search">
                    <i class="bi bi-search"></i>
                  </button>
                </div>
              </div>
              <div class="filter-col">
                <label for="pastoccupants-tower" class="form-label text-muted small fw-semibold">Tower</label>
                <select class="form-select" id="pastoccupants-tower">
                  <option value="all">All Towers</option>
                  <option value="Tower 1">Tower 1</option>
                  <option value="Tower 2">Tower 2</option>
                </select>
              </div>
              <div class="filter-col">
                <label for="pastoccupants-type" class="form-label text-muted small fw-semibold">Resident Type</label>
                <select class="form-select" id="pastoccupants-type">
                  <option value="all">All Resident Types</option>
                  <option value="tenant">Tenant</option>
                  <option value="owner">Owner</option>
                </select>
              </div>
              <div class="ms-auto">
                <button id="pastoccupants-add" class="btn btn-success d-flex align-items-center gap-2 px-3" type="button">
                  <i class="bi bi-person-plus"></i><span>Add Past Occupant</span>
                </button>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th scope="col">Tower / Unit</th>
                    <th scope="col">Resident Name</th>
                    <th scope="col">Resident Type</th>
                    <th scope="col">Lease Type</th>
                    <th scope="col">Contract End</th>
                    <th scope="col" class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody id="pastoccupants-table-body">
                  @forelse ($pastOccupants as $occupant)
                    <tr>
                      <td>{{ $occupant['tower'] ?? '—' }} / {{ $occupant['unitLabel'] ?? '—' }}</td>
                      <td>{{ $occupant['residentName'] ?: 'Unknown' }}</td>
                      <td>{{ $occupant['residentType'] }}</td>
                      <td>{{ $occupant['leaseType'] ?? '—' }}</td>
                      <td>{{ $occupant['contractEnd'] ?? '—' }}</td>
                      <td class="text-end">
                        <button class="btn btn-sm btn-outline-secondary" type="button">View</button>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" class="text-center text-muted py-4">Historical occupant records will appear here.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <div class="modal fade" id="pastOccupantTypeModal" tabindex="-1" aria-labelledby="pastOccupantTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="pastOccupantTypeModalLabel">Add Past Occupant</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-4">Choose the resident type for the historical occupancy record.</p>
          <div class="row gy-3">
            <div class="col-12 col-md-6">
              <button id="pastoccupants-add-tenant" type="button" class="card h-100 text-start text-decoration-none border border-2 border-primary shadow-sm p-3 d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-primary text-uppercase fw-semibold">Tenant</span>
                    <i class="bi bi-people fs-2 text-primary"></i>
                  </div>
                  <h5 class="card-title mb-2">Historical Tenant</h5>
                  <p class="card-text text-muted mb-0">Record a past lease, move-out, or expired tenancy.</p>
                </div>
                <span class="mt-4 text-primary fw-semibold">Select Tenant</span>
              </button>
            </div>
            <div class="col-12 col-md-6">
              <button id="pastoccupants-add-owner" type="button" class="card h-100 text-start text-decoration-none border border-2 border-secondary shadow-sm p-3 d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-secondary text-uppercase fw-semibold">Owner</span>
                    <i class="bi bi-person-badge fs-2 text-secondary"></i>
                  </div>
                  <h5 class="card-title mb-2">Historical Owner</h5>
                  <p class="card-text text-muted mb-0">Record a past owner sale or ownership transfer.</p>
                </div>
                <span class="mt-4 text-secondary fw-semibold">Select Owner</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="pastOccupantFormModal" tabindex="-1" aria-labelledby="pastOccupantFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="pastoccupant-form-title">Add Historical Record</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="pastoccupant-form">
          <input type="hidden" id="pastoccupant-type-input" name="residentType" value="" />
          <div class="modal-body">
            <div class="row gx-3 gy-3">
              <div class="col-12 col-md-6">
                <label for="pastoccupant-tower" class="form-label">Tower</label>
                <select id="pastoccupant-tower" class="form-select" required>
                  <option value="">Choose tower...</option>
                  <option value="Tower 1">Tower 1</option>
                  <option value="Tower 2">Tower 2</option>
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label for="pastoccupant-unit" class="form-label">Unit</label>
                <input type="text" id="pastoccupant-unit" class="form-control" placeholder="Enter unit label" required />
              </div>
              <div class="col-12 col-md-4">
                <label for="pastoccupant-first-name" class="form-label">First Name</label>
                <input type="text" id="pastoccupant-first-name" class="form-control" placeholder="First name" required />
              </div>
              <div class="col-12 col-md-4">
                <label for="pastoccupant-middle-name" class="form-label">Middle Name</label>
                <input type="text" id="pastoccupant-middle-name" class="form-control" placeholder="Middle name" />
              </div>
              <div class="col-12 col-md-4">
                <label for="pastoccupant-last-name" class="form-label">Last Name</label>
                <input type="text" id="pastoccupant-last-name" class="form-control" placeholder="Last name" required />
              </div>
              <div class="col-12 col-md-6">
                <label for="pastoccupant-contract-end" class="form-label">Contract End</label>
                <input type="date" id="pastoccupant-contract-end" class="form-control" required />
              </div>
              <div class="col-12 col-md-6">
                <label for="pastoccupant-reference" class="form-label">Reference</label>
                <input type="text" id="pastoccupant-reference" class="form-control" placeholder="Sale document or lease reference" />
              </div>
              <div class="col-12">
                <label for="pastoccupant-notes" class="form-label">Notes</label>
                <textarea id="pastoccupant-notes" class="form-control" rows="3" placeholder="Additional remarks"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Save Historical Record</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script src="{{ asset('js/pastoccupants.js') }}"></script>
</body>
</html>

