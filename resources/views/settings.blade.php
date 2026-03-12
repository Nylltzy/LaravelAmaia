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
      <div class="d-flex align-items-center ms-auto">
        <span class="me-3 d-none d-sm-inline">Hi, Admin</span>
        <button type="button" class="btn notification-btn me-2" id="notificationBtn" aria-label="Notifications" title="Notifications">
          <i class="bi bi-bell"></i>
          <span class="notification-dot" aria-hidden="true"></span>
        </button>
        <div class="dropdown">
          <a class="btn p-0 border-0 bg-transparent dropdown-toggle d-flex align-items-center" href="#" role="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="rounded-circle bg-secondary text-white d-flex justify-content-center align-items-center profile-circle">A</div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item active" href="{{ route('settings.index') }}">Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">Logout</button>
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
        <a class="sidebar-link" href="/tenant"><i class="bi bi-people"></i><span>Tenants</span></a>
        <a class="sidebar-link" href="/owner"><i class="bi bi-person-badge"></i><span>Owners</span></a>
        <a class="sidebar-link" href="/units"><i class="bi bi-building"></i><span>Units</span></a>
      </nav>
    </div>
  </div>

  <div class="page-shell">
    <aside class="app-sidebar d-none d-lg-flex flex-column">
      <div class="sidebar-brand">Property Records</div>
      <nav class="nav flex-column gap-1">
        <a class="sidebar-link" href="/tenant"><i class="bi bi-people"></i><span>Tenants</span></a>
        <a class="sidebar-link" href="/owner"><i class="bi bi-person-badge"></i><span>Owners</span></a>
        <a class="sidebar-link" href="/units"><i class="bi bi-building"></i><span>Units</span></a>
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
          <h2 class="mb-0 fw-bold text-success">Account Settings</h2>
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

        <div class="row g-3">
          <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-header bg-white fw-semibold">Change Admin Email</div>
              <div class="card-body">
                <form method="POST" action="{{ route('settings.email.update') }}">
                  @csrf
                  <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">New Email</label>
                    <input
                      type="email"
                      id="email"
                      name="email"
                      class="form-control @error('email') is-invalid @enderror"
                      value="{{ old('email', $admin?->email) }}"
                      required
                    />
                    @error('email')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <button type="submit" class="btn btn-success" @if(!$admin) disabled @endif>
                    Save Email
                  </button>
                </form>
              </div>
            </div>
          </div>

          <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-header bg-white fw-semibold">Change Admin Password</div>
              <div class="card-body">
                <form method="POST" action="{{ route('settings.password.update') }}">
                  @csrf
                  <div class="mb-3">
                    <label for="current_password" class="form-label fw-semibold">Current Password</label>
                    <input
                      type="password"
                      id="current_password"
                      name="current_password"
                      class="form-control @error('current_password') is-invalid @enderror"
                      required
                      autocomplete="current-password"
                    />
                    @error('current_password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">New Password</label>
                    <input
                      type="password"
                      id="password"
                      name="password"
                      class="form-control @error('password') is-invalid @enderror"
                      required
                      autocomplete="new-password"
                    />
                    @error('password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                    <input
                      type="password"
                      id="password_confirmation"
                      name="password_confirmation"
                      class="form-control"
                      required
                      autocomplete="new-password"
                    />
                    <div id="password_mismatch_feedback" class="invalid-feedback d-none">Passwords do not match.</div>
                  </div>
                  <button type="submit" class="btn btn-success" @if(!$admin) disabled @endif>
                    Save Password
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const passwordInput = document.getElementById('password');
      const confirmInput = document.getElementById('password_confirmation');
      const feedback = document.getElementById('password_mismatch_feedback');

      function checkMatch() {
        const mismatch = confirmInput.value !== '' && passwordInput.value !== confirmInput.value;
        confirmInput.classList.toggle('is-invalid', mismatch);
        if (feedback) {
          feedback.classList.toggle('d-none', !mismatch);
        }
      }

      if (passwordInput && confirmInput) {
        passwordInput.addEventListener('input', checkMatch);
        confirmInput.addEventListener('input', checkMatch);
      }
    });
  </script>
</body>
</html>
