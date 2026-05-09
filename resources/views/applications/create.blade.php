<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ ucfirst($type) }} Application - {{ config('app.name', 'Amaia RMS') }}</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <style>
    body {
      background: #f8fafc;
      font-family: Poppins, Arial, sans-serif;
    }

    .application-shell {
      max-width: 980px;
      margin: 0 auto;
    }

    .application-shell .modal-dialog {
      max-width: 860px;
      margin: 0 auto;
    }

    .application-shell .btn-close {
      display: none;
    }

    .page-num {
      align-items: center;
      border: 1px solid #d1d5db;
      border-radius: 999px;
      display: inline-flex;
      height: 32px;
      justify-content: center;
      width: 32px;
    }

    .page-num.active {
      background: #198754;
      border-color: #198754;
      color: #ffffff;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <header class="container py-4 d-flex align-items-center justify-content-between">
    <a href="{{ url('/') }}" class="d-inline-flex align-items-center text-decoration-none">
      <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" height="44">
    </a>
    <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill px-4">Back</a>
  </header>

  <main class="container pb-5">
    <div class="application-shell">
      <div class="mb-3">
        <h1 class="h3 fw-bold mb-1">{{ ucfirst($type) }} Application</h1>
        <p class="text-secondary mb-0">Fill out the form. Admins will review it before it is added.</p>
      </div>

      <div id="applicationAlert" class="alert d-none" role="alert"></div>

      <div id="editInfoModal">
        <div class="modal-dialog modal-lg">
          @if ($type === 'tenant')
            @include('partials.modals.tenant-edit-info-modal-content')
          @else
            @include('partials.modals.owner-edit-info-modal-content')
          @endif
        </div>
      </div>
    </div>
  </main>

  <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/resident-application.js') }}"></script>
</body>
</html>
