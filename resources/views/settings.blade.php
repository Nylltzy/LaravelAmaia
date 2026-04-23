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
        <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Unit Documentations</span></a>        <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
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
        <a class="sidebar-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-text"></i><span>Unit Documentations</span></a>        <a class="sidebar-link" href="{{ route('pastoccupants.index') }}"><i class="bi bi-clock-history"></i><span>Past Occupants</span></a>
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

  @if (session('admin_success'))
    <div class="alert alert-success">{{ session('admin_success') }}</div>
  @endif

  @if ($errors->has('admin'))
    <div class="alert alert-danger">{{ $errors->first('admin') }}</div>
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

            @php
              $loggedInUserName = trim((string) (auth()->user()?->name ?? 'Admin'));
              $nameParts = preg_split('/\s+/', $loggedInUserName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
              $firstName = $nameParts[0] ?? $loggedInUserName;
              $lastName = $nameParts[count($nameParts) - 1] ?? '';
              $currentUserNamePreview = count($nameParts) > 1 ? "{$firstName} {$lastName}" : $firstName;
            @endphp

            <div class="mb-3">
              <label for="current_user_name" class="form-label text-muted small fw-semibold">Current User Name</label>
              <div class="input-group">
                <input
                  type="text"
                  id="current_user_name"
                  class="form-control bg-light border-0"
                  value="{{ $currentUserNamePreview }}"
                  disabled
                  readonly
                />
                <span class="input-group-text bg-light border-0 text-muted">
                  <i class="bi bi-person-fill" aria-hidden="true"></i>
                </span>
              </div>
            </div>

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
              <div>Changing your email requires verification. A 6-digit code will be sent to the new address.</div>
            </div>
          </form>

          @if ($pendingEmailChange)
            <div class="modal fade" id="emailVerificationModal" tabindex="-1" aria-labelledby="emailVerificationModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4">
                  <div class="modal-header border-0">
                    <h5 class="modal-title" id="emailVerificationModalLabel">Verify Email Change</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <p class="text-muted">A verification code was sent to <strong>{{ $pendingEmailChange->new_email }}</strong>. Enter the 6-digit code below to confirm the change.</p>

                    <form method="POST" action="{{ route('settings.email.verify') }}">
                      @csrf

                      <div class="mb-3">
                        <label for="verification_code" class="form-label text-muted small fw-semibold">Verification Code</label>
                        <input
                          type="text"
                          inputmode="numeric"
                          pattern="\d{6}"
                          maxlength="6"
                          id="verification_code"
                          name="code"
                          class="form-control bg-light border-0 @error('code') is-invalid @enderror"
                          value="{{ old('code') }}"
                          placeholder="Enter 6-digit code"
                          required
                          oninput="this.value = this.value.replace(/\D/g, '').slice(0, 6);"
                        />
                        @error('code')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>

                      <button type="submit" class="btn btn-success w-100 py-2 fw-semibold text-uppercase">
                        Verify Email Change
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            @if (session('email_verification_sent') || $errors->has('code') || old('code'))
              <script>
                document.addEventListener('DOMContentLoaded', function () {
                  var emailModal = new bootstrap.Modal(document.getElementById('emailVerificationModal'));
                  emailModal.show();
                });
              </script>
            @endif
          @endif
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
  @php
    $isSuperAdmin = auth()->user()?->role === 'super_admin';
  @endphp

  @if($isSuperAdmin)
  <div class="row g-4 mt-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm rounded-4 h-100 admin-accounts-card">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
              <h3 class="fw-bold mb-1">Admin Accounts &amp; Access</h3>
              <p class="text-muted mb-0">Securely manage your administrative team and define granular permissions for the entire estate ecosystem.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
              <button type="button" class="btn btn-success admin-accounts-add-btn" data-bs-toggle="modal" data-bs-target="#adminAccountCreateModal">
                <i class="bi bi-person-plus-fill me-2" aria-hidden="true"></i>Add New Account</button>
            </div>
          </div>

          <div class="modal fade" id="adminAccountCreateModal" tabindex="-1" aria-labelledby="adminAccountCreateModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content rounded-4 border-0 shadow-sm">
                <div class="modal-header border-0">
                  <h5 class="modal-title fw-semibold d-flex align-items-center gap-2" id="adminAccountCreateModalLabel">
                    <i class="bi bi-person-plus-fill text-success"></i>
                    Create Admin Account
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="adminAccountCreateForm" method="POST" action="{{ route('settings.admins.store') }}" novalidate>
                  @csrf
                  <div class="modal-body p-4">
                    <div class="row gy-3">
                      <div class="col-12 col-md-6">
                        <label for="adminAccountName" class="form-label small fw-semibold text-muted">
                          <i class="bi bi-person-fill me-1"></i> Full Name
                        </label>
                        <input id="adminAccountName" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter full name" required>
                        <div class="invalid-feedback">Full name is required.</div>
                      </div>
                      <div class="col-12 col-md-6">
                        <label for="adminAccountEmail" class="form-label small fw-semibold text-muted">
                          <i class="bi bi-envelope-fill me-1"></i> Email
                        </label>
                        <input id="adminAccountEmail" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@example.com" required>
                        <div class="invalid-feedback">A valid email address is required.</div>
                      </div>
                      <div class="col-12 col-md-6">
                        <label for="adminAccountPassword" class="form-label small fw-semibold text-muted">
                          <i class="bi bi-lock-fill me-1"></i> Password
                        </label>
                        <input id="adminAccountPassword" name="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Create a password" required autocomplete="new-password">
                        <div class="invalid-feedback">Password is required.</div>
                      </div>
                      <div class="col-12 col-md-6">
                        <label for="adminAccountRole" class="form-label small fw-semibold text-muted">
                          <i class="bi bi-shield-lock-fill me-1"></i> Assigned Role
                        </label>
                        <select id="adminAccountRole" name="role" class="form-select @error('role') is-invalid @enderror" required>
                          <option value="">Select role</option>
                          <option value="admin" {{ old('role', 'admin') === 'admin' ? 'selected' : '' }}>Admin</option>
                          <option value="super_admin" {{ old('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                        <div class="invalid-feedback">Please select a role.</div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer border-0 py-3">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                      <i class="bi bi-x-lg me-1"></i> Cancel
                    </button>
                    <button id="adminAccountCreateButton" type="submit" class="btn btn-success">
                      <i class="bi bi-check2-circle me-1"></i> Create Account
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <div class="table-responsive admin-accounts-table-wrap">
            <table class="table align-middle mb-0 admin-accounts-table">
              <thead>
                <tr>
                  <th scope="col">Account Holder</th>
                  <th scope="col">Assigned Role</th>
                  <th scope="col">Last Interaction</th>
                  <th scope="col" class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($adminAccounts as $account)
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <div class="admin-account-avatar">{{ strtoupper(substr($account->name, 0, 1)) }}</div>
                        <div>
                          <div class="fw-semibold">{{ $account->name }}</div>
                          <div class="text-muted small">{{ $account->email }}</div>
                        </div>
                      </div>
                    </td>
                    <td>
                      @php
                        $roleLabel = $account->role === 'super_admin' ? 'Super Admin' : 'Admin';
                        $roleClass = $account->role === 'super_admin' ? 'role-super-admin' : 'role-admin';
                      @endphp
                      <span class="badge rounded-pill admin-role-pill {{ $roleClass }}">{{ $roleLabel }}</span>
                    </td>
                    <td class="text-muted">{{ $account->updated_at?->diffForHumans() ?? 'Never' }}</td>
                    <td class="text-end">
                      @if($account->id === auth()->id())
                        <button class="btn btn-sm btn-secondary border disabled" type="button" aria-label="Cannot delete current account">
                          <i class="bi bi-lock-fill"></i>
                        </button>
                      @else
                        <form method="POST" action="{{ route('settings.admins.destroy', $account) }}" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button class="btn btn-sm btn-light border text-danger" type="submit" aria-label="Delete account">
                            <i class="bi bi-trash3"></i>
                          </button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center text-muted py-4">No admin accounts found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif
    </main>
  </div>
<script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  <script src="{{ asset('js/settings.js') }}"></script>
  @if ($errors->any() && old('name'))
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var modal = new bootstrap.Modal(document.getElementById('adminAccountCreateModal'));
        modal.show();
      });
    </script>
  @endif
</body>
</html>
