<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Amaia RMS - Owners</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/owner.css') }}" />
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

<div class='page-shell'>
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

  <div class='content-wrapper'>
    <div class='d-lg-none px-3 pt-3'>
      <button class='btn btn-outline-success' type='button' data-bs-toggle='offcanvas' data-bs-target='#mobileSidebar' aria-controls='mobileSidebar'>
        <i class='bi bi-list me-1'></i> Menu
      </button>
    </div>

  <div class="container-xl px-3 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <h2 class="mb-0 fw-bold text-success">Owners Overview</h2>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="row g-2 align-items-center justify-content-between">
          <div class="col-12 col-xl d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2">
            <div class="input-group flex-grow-1">
              <input id="ownerSearch" class="form-control" type="search" placeholder="Enter name or unit number..." aria-label="Search owners" />
              <button id="searchBtn" class="btn btn-outline-secondary" type="button" aria-label="Search">
                <i class="bi bi-search"></i>
              </button>
            </div>
            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
          <select id="towerFilter" class="form-select form-select-sm">
            <option value="all">All Towers</option>
            <option value="A">Tower A</option>
            <option value="B">Tower B</option>
            <option value="C">Tower C</option>
          </select>
          <select id="sortOrder" class="form-select form-select-sm">
            <option value="newest">Newest ? Oldest</option>
            <option value="oldest">Oldest ? Newest</option>
          </select>
            </div>
          </div>
          <div class="col-12 col-xl-auto">
            <button id="addOwnerBtn" class="btn btn-success w-100"><i class="bi bi-plus-circle me-1"></i>Add Owner</button>
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mt-3">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="ownerTable">
          <thead class="table-light">
            <tr>
              <th scope="col">Name</th>
              <th scope="col" class="text-center">Tower</th>
              <th scope="col" class="text-center">Unit</th>
              <th scope="col" class="text-center">Date Registered</th>
              <th scope="col" class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="ownerList"></tbody>
        </table>
      </div>
    </div>
  </div>
  </div>
</div>

  <!-- View Info Modal -->
  <div class="modal fade" id="viewInfoModal" tabindex="-1" aria-labelledby="viewInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewInfoLabel">Owner Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="owner-details row g-3">
            <div class="col-12 col-md-6"><strong>Tower:</strong> <span id="owTower">-</span></div>
            <div class="col-12 col-md-6"><strong>Unit No:</strong> <span id="owUnit">-</span></div>
            <div class="col-12 col-md-6"><strong>Name:</strong> <span id="owName">-</span></div>
            <div class="col-12 col-md-6"><strong>Tax Identification Number:</strong> <span id="owTIN">-</span></div>
            <div class="col-12 col-md-6"><strong>ACR Number (for foreigners):</strong> <span id="owACR">-</span></div>
            <div class="col-12 col-md-6"><strong>Spouse Name:</strong> <span id="owSpouse">-</span></div>
            <div class="col-12"><strong>Kids' Information:</strong> <div id="owKids">-</div></div>
            <div class="col-12 col-md-6"><strong>Contact Person in case of emergency:</strong> <div id="owContact">-</div></div>
            <div class="col-12 col-md-6"><strong>Other Relatives Living in the Unit:</strong> <div id="owRelatives">-</div></div>
            <div class="col-12 col-md-6"><strong>Domestic Helpers:</strong> <div id="owHelpers">-</div></div>
            <div class="col-12 col-md-6"><strong>With Special Needs (During Emergencies):</strong> <div id="owNeeds">-</div></div>
            <div class="col-12"><strong>Registered Vehicles:</strong> <div id="owVehicles">-</div></div>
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
  <div class="modal fade" id="docsModal" tabindex="-1" aria-labelledby="docsLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="docsLabel">Owner Documents</h5>
            <div class="text-muted small">for <span id="docsOwnerName">-</span></div>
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
              <label class="btn btn-outline-secondary" for="docViewList">List</label>
              <input type="radio" class="btn-check" name="docView" id="docViewGrid" autocomplete="off">
              <label class="btn btn-outline-secondary" for="docViewGrid">Grid</label>
            </div>
          </div>

          <div id="docsUploadPanel" class="card d-none mb-3">
            <div class="card-header fw-semibold">Upload Documents</div>
            <div class="card-body">
              <div class="mb-3">
                <label for="docUploadFile" class="form-label fw-semibold">File</label>
                <input type="file" class="form-control form-control-sm" id="docUploadFile" required />
              </div>
              <div class="mb-3">
                <label for="docUploadCategory" class="form-label fw-semibold">Category</label>
                <input type="text" class="form-control form-control-sm" id="docUploadCategory" placeholder="Enter Category" required />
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

                    <div id="docsContainer" class="docs-container list-group view-list">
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

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editLabel">Edit Information</h5>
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
          <div class="mb-3">
            <label for="editStatus" class="form-label fw-bold">Status:</label>
            <select id="editStatus" class="form-select" required>
              <option value="">-- Select Status --</option>
              <option value="Occupied">Occupied</option>
              <option value="Maintenance">Maintenance</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success" id="saveChangesBtn">Save Changes</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Info Modal (scrollable, 3 pages + preview) -->
  <div class="modal fade" id="editInfoModal" tabindex="-1" aria-labelledby="editInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editInfoLabel"><i class="bi bi-person-vcard me-2"></i>Edit Owner Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editOwnerForm" method="POST" action="{{ route('api.owners.store') }}">
            @csrf
            <div class="edit-page" data-page="1">
              <div class="mb-3">
                <h5 class="text-center mb-4 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>OWNERS' INFORMATION SHEET</h5>
                <div class="mb-3">
                  <label for="owTower" class="form-label fw-bold">Tower or Phase:</label>
                  <input type="text" id="owTower" name="tower" placeholder="Tower" required class="form-control">
                  <div class="invalid-feedback">This field is required.</div>
                </div>
                <div class="mb-3">
                  <label for="owUnit" class="form-label fw-bold">Unit No. or Block No.:</label>
                  <input type="text" id="owUnit" name="unit" placeholder="Unit No." required class="form-control">
                  <div class="invalid-feedback">This field is required.</div>
                </div>
                <div class="mb-3">
                  <label for="owParking" class="form-label fw-bold">Parking or Lot No.:</label>
                  <input type="text" id="owParking" name="parking" placeholder="Parking" required class="form-control">
                  <div class="invalid-feedback">This field is required.</div>
                </div>
              </div>
              <hr/><h6><i class="bi bi-person-lines-fill me-2 text-primary"></i>Resident's Data</h6>
              <div class="mb-3">
                <label for="owTitle" class="form-label fw-bold">Title:</label>
                <input type="text" id="owTitle" name="title" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owLast" class="form-label fw-bold">Last Name:</label>
                <input type="text" id="owLast" name="last" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owFirst" class="form-label fw-bold">First Name:</label>
                <input type="text" id="owFirst" name="first" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owMiddle" class="form-label fw-bold">Middle Name:</label>
                <input type="text" id="owMiddle" name="middle" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owBirth" class="form-label fw-bold">Birthdate (mm/dd/yyyy):</label>
                <input id="owBirth" type="date" name="birth" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owCivil" class="form-label fw-bold">Civil Status:</label>
                <select id="owCivil" name="civil" required class="form-select">
                    <option value="">-- Select Civil Status --</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                    <option value="Divorced">Divorced</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="owNationality" class="form-label fw-bold">Nationality:</label>
                <input type="text" id="owNationality" name="nationality" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owACR" class="form-label fw-bold">ACR No. (for foreigners):</label>
                <input type="text" id="owACR" name="acr" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owCompany" class="form-label fw-bold">Company Name:</label>
                <input type="text" id="owCompany" name="company" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owProfession" class="form-label fw-bold">Profession:</label>
                <input type="text" id="owProfession" name="profession" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owTIN" class="form-label fw-bold">Tax Identification No.:</label>
                <input type="text" id="owTIN" name="tin" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owPermanent" class="form-label fw-bold">Permanent Address:</label>
                <input type="text" id="owPermanent" name="permanent" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owMailing" class="form-label fw-bold">Preferred Mailing Address:</label>
                <input type="text" id="owMailing" name="mailing" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owMobile" class="form-label fw-bold">Mobile Phone No.:</label>
                <input type="tel" id="owMobile" name="mobile" required class="form-control" pattern="09\d{9}" minlength="11" maxlength="11" inputmode="numeric">
              </div>
              <div class="mb-3">
                <label for="owHome" class="form-label fw-bold">Home Phone No.:</label>
                <input type="tel" id="owHome" name="home" required class="form-control" pattern="09\d{9}" minlength="11" maxlength="11" inputmode="numeric">
              </div>
              <div class="mb-3">
                <label for="owWork" class="form-label fw-bold">Work Phone No.:</label>
                <input type="tel" id="owWork" name="work" required class="form-control" pattern="09\d{9}" minlength="11" maxlength="11" inputmode="numeric">
              </div>
              <div class="mb-3">
                <label for="owEmailPersonal" class="form-label fw-bold">Personal E-mail Address:</label>
                <input type="email" id="owEmailPersonal" name="emailPersonal" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owEmailWork" class="form-label fw-bold">Work E-mail Address:</label>
                <input type="email" id="owEmailWork" name="emailWork" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owHobbies" class="form-label fw-bold">Hobbies / Interests:</label>
                <input type="text" id="owHobbies" name="hobbies" required class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSports" class="form-label fw-bold">Sports:</label>
                <input type="text" id="owSports" name="sports" required class="form-control">
              </div>
            </div>
            <div class="edit-page d-none" data-page="2">
              <h6><i class="bi bi-people-fill me-2 text-primary"></i>Spouse's Data</h6>
              <div class="mb-3">
                <label for="owSpTitle" class="form-label fw-bold">Title:</label>
                <input type="text" id="owSpTitle" name="spouseTitle" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpLast" class="form-label fw-bold">Last Name:</label>
                <input type="text" id="owSpLast" name="spouseLast" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpFirst" class="form-label fw-bold">First Name:</label>
                <input type="text" id="owSpFirst" name="spouseFirst" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpMiddle" class="form-label fw-bold">Middle Name:</label>
                <input type="text" id="owSpMiddle" name="spouseMiddle" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpBirth" class="form-label fw-bold">Birthdate:</label>
                <input id="owSpBirth" type="date" name="spouseBirth" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpGender" class="form-label fw-bold">Gender:</label>
                <input type="text" id="owSpGender" name="spouseGender" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpCivil" class="form-label fw-bold">Civil Status:</label>
                <select id="owSpCivil" name="spouseCivil" class="form-select">
                    <option value="">-- Select Civil Status --</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                    <option value="Divorced">Divorced</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="owSpNationality" class="form-label fw-bold">Nationality:</label>
                <input type="text" id="owSpNationality" name="spouseNationality" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpCompany" class="form-label fw-bold">Company Name:</label>
                <input type="text" id="owSpCompany" name="spouseCompany" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpProfession" class="form-label fw-bold">Profession:</label>
                <input type="text" id="owSpProfession" name="spouseProfession" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpTIN" class="form-label fw-bold">Tax Identification No.:</label>
                <input type="text" id="owSpTIN" name="spouseTIN" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpMobile" class="form-label fw-bold">Mobile Phone No.:</label>
                <input type="tel" id="owSpMobile" name="spouseMobile" class="form-control" pattern="09\d{9}" minlength="11" maxlength="11" inputmode="numeric">
              </div>
              <div class="mb-3">
                <label for="owSpHome" class="form-label fw-bold">Home Phone No.:</label>
                <input type="tel" id="owSpHome" name="spouseHome" class="form-control" pattern="09\d{9}" minlength="11" maxlength="11" inputmode="numeric">
              </div>
              <div class="mb-3">
                <label for="owSpWork" class="form-label fw-bold">Work Phone No.:</label>
                <input type="tel" id="owSpWork" name="spouseWork" class="form-control" pattern="09\d{9}" minlength="11" maxlength="11" inputmode="numeric">
              </div>
              <div class="mb-3">
                <label for="owSpEmailPersonal" class="form-label fw-bold">Personal E-mail Address:</label>
                <input type="email" id="owSpEmailPersonal" name="spouseEmailPersonal" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpEmailWork" class="form-label fw-bold">Work E-mail Address:</label>
                <input type="email" id="owSpEmailWork" name="spouseEmailWork" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpHobbies" class="form-label fw-bold">Hobbies / Interests:</label>
                <input type="text" id="owSpHobbies" name="spouseHobbies" class="form-control">
              </div>
              <div class="mb-3">
                <label for="owSpSports" class="form-label fw-bold">Sports:</label>
                <input type="text" id="owSpSports" name="spouseSports" class="form-control">
              </div>
            </div>
            <div class="edit-page d-none" data-page="3">
              <div class="mb-3">
                <div class="form-label fw-bold">Kids' Information</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Birthdate</th>
                        <th>Grade / Year Level</th>
                      </tr>
                    </thead>
                    <tbody id="kidsTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm kid-name" name="kid_name" placeholder="Full name"></td>
                        <td><input type="text" class="form-control form-control-sm kid-gender" name="kid_gender" placeholder="Gender"></td>
                        <td><input type="number" class="form-control form-control-sm kid-age" name="kid_age" min="0" placeholder="Age"></td>
                        <td><input type="date" class="form-control form-control-sm kid-birthdate" name="kid_birthdate"></td>
                        <td><input type="text" class="form-control form-control-sm kid-grade" name="kid_grade" placeholder="Grade / Year"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addKidRowBtn">Add</button>
                <textarea id="owKids" name="kids" class="form-control d-none" rows="3"></textarea>
              </div>
              <div class="mb-3">
                <div class="form-label fw-bold">Other Relatives Living in the Unit:</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Relation</th>
                      </tr>
                    </thead>
                    <tbody id="relativesTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm relative-name" name="relative_name" placeholder="Full name"></td>
                        <td><input type="number" class="form-control form-control-sm relative-age" name="relative_age" min="0" placeholder="Age"></td>
                        <td><input type="text" class="form-control form-control-sm relative-relation" name="relative_relation" placeholder="Relation"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addRelativeRowBtn">Add</button>
                <textarea id="owRelatives" name="relatives" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <div class="form-label fw-bold">Domestic Helpers;</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Stay-in</th>
                        <th>Stay-out</th>
                        <th>Day Off</th>
                      </tr>
                    </thead>
                    <tbody id="helpersTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm helper-name" name="helper_name" placeholder="Full name"></td>
                        <td><input type="text" class="form-control form-control-sm helper-position" name="helper_position" placeholder="Position"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input helper-stayin" name="helper_stayin"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input helper-stayout" name="helper_stayout"></td>
                        <td><input type="text" class="form-control form-control-sm helper-dayoff" name="helper_dayoff" placeholder="Day off"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addHelperRowBtn">Add</button>
                <textarea id="owHelpers" name="helpers" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <div class="form-label fw-bold">With Special Needs (During Emergencies):</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>PWD</th>
                        <th>Others</th>
                        <th>Description / Instruction</th>
                      </tr>
                    </thead>
                    <tbody id="needsTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm need-name" name="need_name" placeholder="Full name"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input need-pwd" name="need_pwd"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input need-others" name="need_others"></td>
                        <td><input type="text" class="form-control form-control-sm need-description" name="need_description" placeholder="Instruction"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addNeedRowBtn">Add</button>
                <textarea id="owNeeds" name="needs" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <div class="form-label fw-bold">Registered Vehicles:</div>
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Type</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Color</th>
                        <th>Plate No.</th>
                      </tr>
                    </thead>
                    <tbody id="vehiclesTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm vehicle-type" name="vehicle_type" placeholder="Type"></td>
                        <td><input type="text" class="form-control form-control-sm vehicle-brand" name="vehicle_brand" placeholder="Brand"></td>
                        <td><input type="text" class="form-control form-control-sm vehicle-model" name="vehicle_model" placeholder="Model"></td>
                        <td><input type="text" class="form-control form-control-sm vehicle-color" name="vehicle_color" placeholder="Color"></td>
                        <td><input type="text" class="form-control form-control-sm vehicle-plate" name="vehicle_plate" placeholder="Plate no."></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addVehicleRowBtn">Add</button>
                <textarea id="owVehicles" name="vehicles" class="form-control d-none" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <h6><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Contact Person In Case Of Emergency (should not be living in the unit):</h6>
              </div>
              <div class="mb-3">
                <div class="table-responsive border rounded">
                  <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Name</th>
                        <th>Relation</th>
                        <th>Contact Numbers</th>
                      </tr>
                    </thead>
                    <tbody id="emergencyTableBody">
                      <tr>
                        <td><input type="text" class="form-control form-control-sm owEmergencyName" name="emergency_name" placeholder="Full name"></td>
                        <td><input type="text" class="form-control form-control-sm owEmergencyRelation" name="emergency_relation" placeholder="Relation"></td>
                        <td><input type="text" class="form-control form-control-sm owEmergencyContact" name="emergency_contact" placeholder="Contact numbers"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addEmergencyRowBtn">Add</button>
                <textarea id="owEmergencyList" name="emergencyList" class="form-control d-none" rows="2"></textarea>
                <input type="text" id="owEmergencyName" name="emergencyName" class="form-control d-none">
                <input type="text" id="owEmergencyRelation" name="emergencyRelation" class="form-control d-none">
                <input type="text" id="owEmergencyContact" name="emergencyContact" class="form-control d-none">
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer d-flex align-items-center justify-content-center position-relative">
          <div class="position-absolute start-0 ps-3">
            <button type="button" class="btn btn-outline-secondary d-none" id="backEditBtn">BACK</button>
          </div>
          <div class="page-controls d-flex align-items-center gap-3">
            <div class="pagination-numbers d-flex align-items-center gap-2">
              <span class="page-num active" data-page="1">1</span>
              <span class="page-num" data-page="2">2</span>
              <span class="page-num" data-page="3">3</span>
            </div>
          </div>
          <div class="position-absolute end-0 pe-3">
            <button type="button" class="btn btn-primary me-2" id="submitEditBtn">NEXT</button>
          </div>
        </div>
      </div>
    </div>
  </div>

<script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script src="{{ asset('js/owner.js') }}"></script>

</body>
</html>























