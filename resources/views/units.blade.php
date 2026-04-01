<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Amaia RMS - Units</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/units.css') }}" />
  <link rel="icon" type="image/x-icon" href="{{ asset('static/amaia_logo.png') }}">
</head>
<body class="bg-light units-page">
  <nav class="navbar navbar-expand-lg navbar-light navbar-gradient">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" >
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
          <h2 class="mb-0 fw-bold text-success"><i class="bi bi-building me-2" aria-hidden="true"></i>Units Overview</h2>
          <div class="d-flex flex-column flex-sm-row gap-2 w-100">
            <div class="input-group flex-grow-1">
              <label for="unitSearch" class="visually-hidden">Search units</label>
              <input id="unitSearch" class="form-control" type="search" placeholder="Search by unit or tower" aria-label="Search units" />
              <button class="btn btn-outline-secondary" id="unitSearchBtn" type="button" aria-label="Search">
                <i class="bi bi-search"></i>
              </button>
            </div>
            <div class="unit-tower-filter">
              <label for="towerFilter" class="visually-hidden">Filter by tower</label>
              <select id="towerFilter" class="form-select" aria-label="Filter by tower">
                <option value="" selected>All Towers</option>
                <option value="Tower 1">Tower 1</option>
                <option value="Tower 2">Tower 2</option>
                <option value="Tower 3">Tower 3</option>
              </select>
            </div>
            <button class="btn btn-success text-nowrap" type="button" data-bs-toggle="modal" data-bs-target="#addUnitModal">
              <i class="bi bi-plus-circle me-1"></i>Add Unit
            </button>
          </div>
        </div>

        <div class="row g-3 mb-4 unit-overview-cards">
          <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body">
                <p class="text-muted mb-1">Total Units</p>
                <h3 class="mb-0 fw-bold text-success">0</h3>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body">
                <p class="text-muted mb-1">Occupied</p>
                <h3 class="mb-0 fw-bold text-success">0</h3>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body">
                <p class="text-muted mb-1">Vacant</p>
                <h3 class="mb-0 fw-bold text-success">0</h3>
              </div>
            </div>
          </div>
        </div>

        <div class="card border-0 shadow-sm">
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th scope="col" class="ps-3">Unit No.</th>
                    <th scope="col">Tower</th>
                    <th scope="col">Status</th>
                    <th scope="col">Owner</th>
                    <th scope="col">Tenant</th>
                    <th scope="col" class="text-end pe-5">Action</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- View Unit Info Modal -->
  <div class="modal fade" id="unitViewInfoModal" tabindex="-1" aria-labelledby="unitViewInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="unitViewInfoLabel">Unit Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3 align-items-stretch">
            <div class="col-12 col-md-6"><strong>Unit No:</strong> <span id="vuUnitNo">-</span></div>
            <div class="col-12 col-md-6"><strong>Tower:</strong> <span id="vuTower">-</span></div>
            <div class="col-12 col-md-6"><strong>Status:</strong> <span id="vuStatus" class="badge text-bg-secondary">-</span></div>
            <div class="col-12 col-md-6"><strong>Owner:</strong> <span id="vuOwner">-</span></div>
            <div class="col-12"><strong>Tenant:</strong> <span id="vuTenant">-</span></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-outline-secondary" id="unitHistoryBtn">VIEW HISTORY</button>
          <button type="button" class="btn btn-success" id="unitViewDocsBtn">VIEW DOCUMENTS</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Unit History Modal -->
  <div class="modal fade" id="unitHistoryModal" tabindex="-1" aria-labelledby="unitHistoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="unitHistoryLabel">Unit History</h5>
            <div class="text-muted small">for <span id="unitHistoryUnitNo">-</span></div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <h6 class="mb-2">Previous Owners</h6>
            <div id="unitOwnerHistoryList" class="history-list"></div>
          </div>
          <div>
            <h6 class="mb-2">Previous Tenants</h6>
            <div id="unitTenantHistoryList" class="history-list"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success" id="addHistoryEntryBtn">ADD HISTORY RECORD</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Add History Record Modal -->
  <div class="modal fade" id="addHistoryRecordModal" tabindex="-1" aria-labelledby="addHistoryRecordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addHistoryRecordLabel">Add History Record</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addHistoryRecordForm">
            <div class="mb-3">
              <label for="historyRole" class="form-label fw-semibold">Record Type</label>
              <select id="historyRole" class="form-select" required>
                <option value="" selected disabled>Select type</option>
                <option value="owner">Owner</option>
                <option value="tenant">Tenant</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="historyName" class="form-label fw-semibold">Owner/Tenant Name</label>
              <input type="text" id="historyName" class="form-control" required />
            </div>
            <div class="row g-2">
              <div class="col-12 col-md-6">
                <label for="historyTower" class="form-label fw-semibold">Tower</label>
                <input type="text" id="historyTower" class="form-control" readonly />
              </div>
              <div class="col-12 col-md-6">
                <label for="historyUnit" class="form-label fw-semibold">Unit</label>
                <input type="text" id="historyUnit" class="form-control" readonly />
              </div>
            </div>
            <div id="historyTenantContractFields" class="row g-2 mt-1 d-none">
              <div class="col-12 col-md-6">
                <label for="historyContractStart" class="form-label fw-semibold">Contract Start</label>
                <input type="date" id="historyContractStart" class="form-control" />
              </div>
              <div class="col-12 col-md-6">
                <label for="historyContractEnd" class="form-label fw-semibold">Contract End</label>
                <input type="date" id="historyContractEnd" class="form-control" />
              </div>
            </div>
            <div class="mt-3">
              <label for="historyRecordFiles" class="form-label fw-semibold d-block">Attachments</label>
              <input type="file" id="historyRecordFiles" class="d-none" multiple accept=".pdf,.png,.jpg,.jpeg,.doc,.docx" />
              <button type="button" class="btn btn-outline-primary btn-sm" id="historyAttachBtn">
                <i class="bi bi-paperclip me-1"></i>Attach Documents / Pictures
              </button>
              <div id="historyAttachCount" class="small text-muted mt-2">No files selected.</div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success" id="saveHistoryRecordBtn">Save Record</button>
        </div>
      </div>
    </div>
  </div>

  <!-- View Unit Documents Modal -->
  <div class="modal fade" id="unitDocsModal" tabindex="-1" aria-labelledby="unitDocsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="unitDocsLabel">Unit Documents</h5>
            <div class="text-muted small">for <span id="unitDocsUnitNo">-</span></div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="small text-muted mb-3">
            Owner: <span id="unitDocsOwner">-</span> | Tenant: <span id="unitDocsTenant">-</span>
          </div>
          <div class="small text-muted mb-3">
            Source: <span id="unitDocsSource">Current Unit Records</span>
          </div>
          <div class="docs-toolbar d-flex flex-wrap align-items-center gap-2 mb-3" id="unitDocsToolbar">
            <div class="d-flex align-items-center gap-2 me-auto">
              <label for="unitDocCategory" class="form-label mb-0 fw-semibold">Category</label>
              <select id="unitDocCategory" class="form-select form-select-sm">
                <option value="all">All Categories</option>
                <option value="ownership">Ownership</option>
                <option value="leases">Leases</option>
                <option value="billing">Billing</option>
                <option value="photos">Photos</option>
              </select>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="unitDocsUploadToggle">
              <i class="bi bi-upload"></i> Add Document
            </button>
            <div class="btn-group" role="group" aria-label="Unit documents view mode">
              <input type="radio" class="btn-check" name="unitDocView" id="unitDocViewList" autocomplete="off" checked>
              <label class="btn btn-outline-secondary" for="unitDocViewList">List</label>
              <input type="radio" class="btn-check" name="unitDocView" id="unitDocViewGrid" autocomplete="off">
              <label class="btn btn-outline-secondary" for="unitDocViewGrid">Grid</label>
            </div>
          </div>

          <div id="unitDocsUploadPanel" class="card d-none mb-3">
            <div class="card-header fw-semibold">Upload Documents</div>
            <div class="card-body">
              <div class="mb-3">
                <label for="unitDocUploadFile" class="form-label fw-semibold">File</label>
                <input type="file" class="form-control form-control-sm" id="unitDocUploadFile" required />
              </div>
              <div class="mb-3">
                <label for="unitDocUploadCategory" class="form-label fw-semibold">Category</label>
                <input type="text" class="form-control form-control-sm" id="unitDocUploadCategory" placeholder="Enter Category" required />
              </div>
              <div class="mb-3">
                <label for="unitDocUploadDesc" class="form-label fw-semibold">Description</label>
                <textarea class="form-control form-control-sm" id="unitDocUploadDesc" rows="3" placeholder="Enter short description or leave empty."></textarea>
              </div>
              <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-primary" id="unitDocUploadBtn">Add Document</button>
              </div>
            </div>
          </div>

          <div id="unitDocsContainer" class="docs-container list-group view-list"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Unit Modal -->
  <div class="modal fade" id="addUnitModal" tabindex="-1" aria-labelledby="addUnitLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg">
        <div class="modal-header bg-success bg-opacity-10 border-bottom">
          <h5 class="modal-title fw-bold text-success" id="addUnitLabel">
            <i class="bi bi-building me-2"></i>Add New Unit
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="addUnitForm">
            <div class="mb-4">
              <label for="addTower" class="form-label fw-bold text-dark">Tower:</label>
              <select id="addTower" class="form-select form-select-lg" required>
                <option value="" selected disabled>-- Select Tower --</option>
                <option value="Tower 1">Tower 1</option>
                <option value="Tower 2">Tower 2</option>
                <option value="Tower 3">Tower 3</option>
              </select>
              <div class="invalid-feedback">Please select a tower.</div>
            </div>

            <div class="mb-4">
              <label for="addUnit" class="form-label fw-bold text-dark">Unit Number:</label>
              <input
                type="text"
                id="addUnit"
                class="form-control form-control-lg"
                placeholder="Enter unit number (e.g. 101)"
                required
              />
              <div class="invalid-feedback">Please enter a unit number.</div>
            </div>

            <div class="mb-4">
              <label for="addAvailability" class="form-label fw-bold text-dark">Availability Status:</label>
              <select id="addAvailability" class="form-select form-select-lg" required>
                <option value="" selected disabled>-- Select Status --</option>
                <option value="Occupied">Occupied</option>
                <option value="Vacant">Vacant</option>
              </select>
              <div class="invalid-feedback">Please select an availability status.</div>
            </div>
          </form>
        </div>
        <div class="modal-footer border-top bg-light p-3">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success" id="submitAddUnitBtn">
            <i class="bi bi-plus-circle me-2"></i>Add Unit
          </button>
        </div>
      </div>
    </div>
  </div>


  <!-- Occupied By Modal -->
  <div class="modal fade" id="occupiedByModal" tabindex="-1" aria-labelledby="occupiedByLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg">
        <div class="modal-header bg-success bg-opacity-10 border-bottom">
          <h5 class="modal-title fw-bold text-success" id="occupiedByLabel">
            <i class="bi bi-person-check me-2"></i>Select Occupant Type
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3 align-items-stretch">
            <div class="col-12 col-md-4 d-flex">
              <button type="button" class="btn btn-outline-secondary w-100 py-4 d-flex flex-column justify-content-center text-center flex-fill" data-occupied-by="Owner" data-bs-dismiss="modal">
                <i class="bi bi-person-badge fs-1 d-block mb-2"></i>
                <span class="fw-semibold">Owner</span>
              </button>
            </div>
            <div class="col-12 col-md-6 d-flex">
              <button type="button" class="btn btn-outline-secondary w-100 py-4 d-flex flex-column justify-content-center text-center flex-fill" data-occupied-by="Tenant" data-bs-dismiss="modal">
                <i class="bi bi-people fs-1 d-block mb-2"></i>
                <span class="fw-semibold">Tenant</span>
              </button>
            </div>
            <div class="col-12 col-md-6 d-flex">
              <button type="button" class="btn btn-outline-secondary w-100 py-4 d-flex flex-column justify-content-center text-center flex-fill" data-occupied-by="OwnerTenant" data-bs-dismiss="modal">
                <i class="bi bi-people-fill fs-1 d-block mb-2"></i>
                <span class="fw-semibold">Owner & Tenant</span>
              </button>
            </div>

          </div>
        </div>
        <div class="modal-footer border-top bg-light p-3">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Occupant Info Modal -->
  <div class="modal fade" id="occupantInfoModal" tabindex="-1" aria-labelledby="editInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" id="occupantInfoModalDialog"></div>
  </div>

  <template id="occupantOwnerTemplate">
    @include('partials.modals.owner-edit-info-modal-content')
  </template>

  <template id="occupantTenantTemplate">
    @include('partials.modals.tenant-edit-info-modal-content')
  </template>
  <!-- Edit Unit Modal -->
  <div class="modal fade" id="editUnitModal" tabindex="-1" aria-labelledby="editUnitLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg">
        <div class="modal-header bg-secondary bg-opacity-10 border-bottom">
          <h5 class="modal-title fw-bold text-secondary" id="editUnitLabel">
            <i class="bi bi-pencil-square me-2"></i><span id="editUnitLabelText">Edit Unit Status</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="editUnitForm">
            <input type="hidden" id="editUnitIndex" />

            <div class="mb-3">
              <div class="form-label fw-bold text-dark">Name:</div>
              <div id="editOwnerName" class="form-control bg-light" aria-readonly="true">-</div>
            </div>

            <div class="mb-3">
              <div class="form-label fw-bold text-dark">Tower No.:</div>
              <div id="editTower" class="form-control bg-light" aria-readonly="true">-</div>
            </div>

            <div class="mb-3">
              <div class="form-label fw-bold text-dark">Unit No.:</div>
              <div id="editUnitNo" class="form-control bg-light" aria-readonly="true">-</div>
            </div>

            <div class="mb-0">
              <label for="editStatus" class="form-label fw-bold text-dark">Status:</label>
              <select id="editStatus" class="form-select" required>
                <option value="Occupied">Occupied</option>
                <option value="Vacant">Vacant</option>
              </select>
              <div class="invalid-feedback">Please select a status.</div>
            </div>
          </form>
        </div>
        <div class="modal-footer border-top bg-light p-3">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success" id="saveUnitEditBtn">
            <i class="bi bi-check-circle me-2"></i>Save Changes
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script src="{{ asset('js/units.js') }}"></script>
</body>
</html>
















