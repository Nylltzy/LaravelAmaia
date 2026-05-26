<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Amaia RMS - Tenants</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}"/>
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}"/>
  <link rel="stylesheet" href="{{ asset('css/tenant.css') }}"/>
  <link rel="icon" type="image/x-icon" href="{{ asset('static/amaia_logo.png') }}">
</head>
<body class="bg-light">
  <!-- Navbar -->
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
      <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Unit Documentations</span></a>
      <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
    </nav>
    </div>
  </div>

<div class='page-shell'>
  <aside class="app-sidebar d-none d-lg-flex flex-column">
    <div class="sidebar-brand">Property Records</div>
<nav class="nav flex-column gap-1">
      <a class="sidebar-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
      <a class="sidebar-link" href="/tenant"><i class="bi bi-people"></i><span>Tenants</span></a>
      <a class="sidebar-link" href="/owner"><i class="bi bi-person-badge"></i><span>Owners</span></a>
      <a class="sidebar-link" href="/units"><i class="bi bi-building"></i><span>Units</span></a>
      <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Unit Documentations</span></a>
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
      </div>  </aside>

  <div class='content-wrapper'>
    <div class='d-lg-none px-3 pt-3'>
      <button class='btn btn-outline-success' type='button' data-bs-toggle='offcanvas' data-bs-target='#mobileSidebar' aria-controls='mobileSidebar'>
        <i class='bi bi-list me-1'></i> Menu
      </button>
    </div>

  <div class="container-xl px-3 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <h2 class="mb-0 fw-bold text-success"><i class="bi bi-people me-2" aria-hidden="true"></i>Tenants Overview</h2>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="row g-2 align-items-center justify-content-between">
          <div class="col-12 col-xl d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2">
            <div class="input-group flex-grow-1">
              <input id="tenantSearch" class="form-control" type="search" placeholder="Enter name or unit number..." aria-label="Search tenants" />
              <button id="searchBtn" class="btn btn-outline-secondary" type="button" aria-label="Search">
                <i class="bi bi-search"></i>
              </button>
            </div>
            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
          <select id="towerFilter" class="form-select form-select-sm">
            <option value="all">All Towers</option>
            <option value="Tower 1">Tower 1</option>
            <option value="Tower 2">Tower 2</option>
          </select>
          <select id="sortOrder" class="form-select form-select-sm">
            <option value="newest">Newest ? Oldest</option>
            <option value="oldest">Oldest ? Newest</option>
          </select>
            </div>
          </div>
          <div class="col-12 col-xl-auto">
            <button id="addTenantBtn" class="btn btn-success w-100"><i class="bi bi-person-add"></i> Add Tenant</button>
          </div>
        </div>
      </div>
    
    <div class="card border-0 shadow-sm mt-3">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tenantTable">
          <thead class="table-light">
            <tr>
              <th scope="col">Name</th>
              <th scope="col" class="text-center">Tower</th>
              <th scope="col" class="text-center">Unit</th>
              <th scope="col" class="text-center">Lease Type</th>
              <th scope="col" class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="tenantList"></tbody>
        </table>
      </div>
      <div class="d-flex flex-column align-items-center gap-2 px-3 py-3 border-top bg-white">
        <div class="text-muted small text-center" id="tenantPaginationSummary">Showing 0 tenants</div>
        <nav aria-label="Tenants pagination">
          <ul class="pagination pagination-sm mb-0" id="tenantPagination"></ul>
        </nav>
      </div>
    </div>
  </div>
</div>

  <!-- View Info Modal -->
  <div class="modal fade" id="viewInfoModal" tabindex="-1" aria-labelledby="viewInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewInfoLabel">Tenant Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="tenant-details row g-3">
            <div class="col-12 col-md-6"><strong>Tower:</strong> <span id="teTower">-</span></div>
            <div class="col-12 col-md-6"><strong>Unit No:</strong> <span id="teUnit">-</span></div>
            <div class="col-12 col-md-6"><strong>Owner of Unit:</strong> <span id="teViewOwnerName">-</span></div>
            <div class="col-12 col-md-6"><strong>Name:</strong> <span id="teName">-</span></div>
            <div class="col-12 col-md-6"><strong>Contract Started:</strong> <span id="teContractStart">-</span></div>
            <div class="col-12 col-md-6"><strong>Contract Ends:</strong> <span id="teContractEnd">-</span></div>
            <div class="col-12 col-md-6"><strong>Tax Identification Number:</strong> <span id="teTIN">-</span></div>
            <div class="col-12 col-md-6"><strong>ACR Number (for foreigners):</strong> <span id="teACR">-</span></div>
            <div class="col-12 col-md-6"><strong>Spouse Name:</strong> <span id="teSpouse">-</span></div>
            <div class="col-12"><strong>Kids' Information:</strong> <div id="teKids">-</div></div>
            <div class="col-12 col-md-6"><strong>Contact Person in case of emergency:</strong> <div id="teContact">-</div></div>
            <div class="col-12 col-md-6"><strong>Other Relatives Living in the Unit:</strong> <div id="teRelatives">-</div></div>
            <div class="col-12 col-md-6"><strong>Domestic Helpers:</strong> <div id="teHelpers">-</div></div>
            <div class="col-12 col-md-6"><strong>With Special Needs (During Emergencies):</strong> <div id="teNeeds">-</div></div>
            <div class="col-12"><strong>Registered Vehicles:</strong> <div id="teVehicles">-</div></div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="printBtn"><i class="bi bi-printer me-2"></i>PRINT</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- View Documents Modal -->
  <div class="modal fade" id="viewDocumentsModal" tabindex="-1" aria-labelledby="viewDocumentsLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="viewDocumentsLabel">Tenant Documents</h5>
            <div class="text-muted small">for <span id="docsTenantName">-</span></div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="docs-toolbar d-flex flex-wrap align-items-center gap-2 mb-3" id="docsToolbar">
            <div class="d-flex align-items-center gap-2 me-auto">
              <label for="docCategory" class="form-label mb-0 fw-semibold">Category</label>
              <select id="docCategory" class="form-select form-select-sm">
                <option value="all">All Categories</option>
                <option value="ids">IDs</option>
                <option value="contracts">Contracts</option>
                <option value="receipts">Receipts</option>
                <option value="photos">Photos</option>
              </select>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="docsUploadToggle">
              <i class="bi bi-upload"></i> Add Document
            </button>
            <div class="btn-group" role="group" aria-label="View mode">
              <input type="radio" class="btn-check" name="docView" id="docViewList" autocomplete="off" checked>
              <label class="btn btn-outline-secondary" for="docViewList"><i class="bi bi-list"></i> List</label>
              <input type="radio" class="btn-check" name="docView" id="docViewGrid" autocomplete="off">
              <label class="btn btn-outline-secondary" for="docViewGrid"><i class="bi bi-grid-3x3-gap"></i> Grid</label>
            </div>
          </div>

          <div id="docsUploadPanel" class="card d-none mb-3">
            <div class="card-header fw-semibold">Upload Documents</div>
            <div class="card-body">
              <div class="mb-3">
                <label for="docUploadFile" class="form-label fw-semibold">File</label>
                <input type="file" class="form-control form-control-sm" id="docUploadFile" />
              </div>
              <div class="mb-3">
                <label for="docUploadCategory" class="form-label fw-semibold">Category</label>
                <input type="text" class="form-control form-control-sm" id="docUploadCategory" placeholder="Enter Category" />
              </div>
              <div class="mb-3">
                <label for="docUploadDesc" class="form-label fw-semibold">Description</label>
                <textarea class="form-control form-control-sm" id="docUploadDesc" rows="3" placeholder="Enter short description or leave empty."></textarea>
              </div>
              <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-primary" id="docUploadBtn">Add Document</button>
              </div>
            </div>
          </div>

                    <div id="documentsContainer" class="documents-container list-group view-list">
            <div class="text-muted p-3">No documents uploaded yet.</div>
          </div>
        </div>
      </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Contract End Update Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editLabel">Update Contract End</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <div class="form-label fw-bold">Name:</div>
            <div id="editName" class="form-control-plaintext">-</div>
          </div>
          <div class="mb-3">
            <div class="form-label fw-bold">Tower:</div>
            <div id="editTower" class="form-control-plaintext">-</div>
          </div>
          <div class="mb-3">
            <div class="form-label fw-bold">Unit:</div>
            <div id="editUnit" class="form-control-plaintext">-</div>
          </div>
          <div class="mb-1">
            <label for="editContractEnd" class="form-label fw-bold">Contract End:</label>
            <input type="date" id="editContractEnd" class="form-control">
          </div>
          <div id="historicalDocsPanel" class="border rounded p-3 mb-3 d-none">
            <div class="alert alert-warning mb-3">
              <div class="mb-1">This contract end date is before today, so this occupant is treated as historical. Upload documents for the historical record below.</div>
            </div>
            <div class="mb-3">
              <label for="historicalDocsFiles" class="form-label">Documents</label>
              <input type="file" id="historicalDocsFiles" class="form-control" multiple />
              <div class="form-text">Upload PDF or image files for historical documents.</div>
            </div>
            <div id="historicalDocsError" class="mb-2"></div>
            <button type="button" class="btn btn-success btn-sm" id="historicalDocsUploadBtn">Upload Historical Documents</button>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success" id="saveChangesBtn">Save Contract End</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Info Modal (scrollable, 3 pages + preview) -->
  <div class="modal fade" id="editInfoModal" tabindex="-1" aria-labelledby="editInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
      @include('partials.modals.tenant-edit-info-modal-content')
    </div>
  </div>
    <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/sidebar.js') }}"></script>
    <script src="{{ asset('js/tenant.js') }}"></script>
</body>
</html>
