<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Amaia RMS - Settings</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/settings.css') }}" />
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
            <div class="rounded-circle bg-secondary text-white d-flex justify-content-center align-items-center profile-circle">A</div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item active d-flex align-items-center" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i><span>Settings</span></a></li>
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
    <h2 class="mb-0 fw-bold text-success"><i class="bi bi-gear me-2" aria-hidden="true"></i>Settings</h2>
  </div>

  <div class="mb-4">
    <h2 class="mb-1 fw-bold">Account Settings</h2>
    <div class="text-muted">Manage your primary administrative credentials and security preferences. Changes here will affect your global login access across all systems.</div>
  </div>

  @if (session('email_success'))
    <div class="alert alert-success">{{ session('email_success') }}</div>
  @endif

  @if (session('password_success'))
    <div class="alert alert-success">{{ session('password_success') }}</div>
  @endif

  @if (!$admin)
    <div class="alert alert-warning">No admin account found in the users table yet.</div>
  @endif

  <div class="row g-4">
    <div class="col-12 col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 d-inline-flex">
              <i class="bi bi-envelope" aria-hidden="true"></i>
            </div>
            <div class="fw-semibold">Change Admin Email</div>
          </div>

          <form method="POST" action="{{ route('settings.email.update') }}">
            @csrf

            <div class="mb-3">
              <label for="current_email" class="form-label text-muted small fw-semibold">Current Email</label>
              <div class="input-group">
                <input
                  type="email"
                  id="current_email"
                  class="form-control bg-light border-0"
                  value="{{ $admin?->email }}"
                  disabled
                  readonly
                />
                <span class="input-group-text bg-light border-0 text-muted">
                  <i class="bi bi-lock-fill" aria-hidden="true"></i>
                </span>
              </div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label text-muted small fw-semibold">New Email Address</label>
              <input
                type="email"
                id="email"
                name="email"
                class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="e.g. admin.new@example.com"
                required
              />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold text-uppercase" @if(!$admin) disabled @endif>
              Save Email
            </button>

            <div class="d-flex gap-2 text-muted small mt-3">
              <i class="bi bi-info-circle" aria-hidden="true"></i>
              <div>Changing your email requires verification. A confirmation link will be sent to the new address.</div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-8">
      <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
              <div class="bg-secondary bg-opacity-10 text-secondary rounded-3 p-2 d-inline-flex">
                <i class="bi bi-key" aria-hidden="true"></i>
              </div>
              <div class="fw-semibold">Security Credentials</div>
            </div>
            <span class="badge bg-success-subtle text-success-emphasis fw-semibold">Updated {{ auth()->user()?->updated_at?->diffForHumans() ?? 'recently' }}</span>
          </div>

          <form method="POST" action="{{ route('settings.password.update') }}">
            @csrf

            <div class="mb-3">
              <label for="current_password" class="form-label text-muted small fw-semibold">Current Password</label>
              <div class="input-group">
                <input
                  type="password"
                  id="current_password"
                  name="current_password"
                  class="form-control bg-light border-0 @error('current_password') is-invalid @enderror"
                  required
                  autocomplete="current-password"
                />
                <button class="btn btn-light border-0" type="button" data-toggle-password="current_password" aria-label="Toggle password visibility">
                  <i class="bi bi-eye-slash" aria-hidden="true"></i>
                </button>
              </div>
              @error('current_password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-6">
                <label for="password" class="form-label text-muted small fw-semibold">New Password</label>
                <div class="input-group">
                  <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control bg-light border-0 @error('password') is-invalid @enderror"
                    required
                    autocomplete="new-password"
                  />
                  <button class="btn btn-light border-0" type="button" data-toggle-password="password" aria-label="Toggle password visibility">
                    <i class="bi bi-eye-slash" aria-hidden="true"></i>
                  </button>
                </div>
                @error('password')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-12 col-md-6">
                <label for="password_confirmation" class="form-label text-muted small fw-semibold">Confirm New Password</label>
                <div class="input-group">
                  <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control bg-light border-0"
                    required
                    autocomplete="new-password"
                  />
                  <button class="btn btn-light border-0" type="button" data-toggle-password="password_confirmation" aria-label="Toggle password visibility">
                    <i class="bi bi-eye-slash" aria-hidden="true"></i>
                  </button>
                </div>
                <div id="password_mismatch_feedback" class="invalid-feedback d-none">Passwords do not match.</div>
              </div>
            </div>

            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mt-3">
              <div class="small text-muted">
                <div class="fw-semibold mb-1 text-body">Password Requirements:</div>
                <ul class="mb-0 ps-3">
                  <li>Minimum 12 characters</li>
                  <li>Mix of letters, numbers, and symbols</li>
                </ul>
              </div>

              <button type="submit" class="btn btn-success px-5 py-2 fw-semibold text-uppercase" @if(!$admin) disabled @endif>
                Save Password
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm rounded-4 mt-4">
    <div class="card-body p-4">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <div class="bg-success text-white rounded-3 p-3 d-inline-flex">
            <i class="bi bi-shield-lock" aria-hidden="true"></i>
          </div>
          <div>
            <div class="fw-semibold">Two-Factor Authentication</div>
            <div class="text-muted small">Add an extra layer of security to your admin account by requiring more than just a password to log in.</div>
          </div>
        </div>
        <button type="button" class="btn btn-light border fw-semibold" disabled>
          Configure MFA <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </div>
</div>
    </main>
  </div>
  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script src="{{ asset('js/settings.js') }}"></script>
</body>
</html>





