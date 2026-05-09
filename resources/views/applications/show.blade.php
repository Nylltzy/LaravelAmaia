<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Application Review - {{ config('app.name', 'Amaia RMS') }}</title>
  <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}">
</head>
<body class="bg-light">
  <main class="container py-5" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">{{ ucfirst($application->type) }} Application</h1>
        <div class="text-secondary">Status: <span class="fw-semibold">{{ ucfirst($application->status) }}</span></div>
      </div>
      <a href="{{ route($application->type === 'tenant' ? 'tenant.index' : 'owner.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    @if (session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h5 fw-bold mb-3">Main Details</h2>
        <div class="row g-3">
          @foreach ($fields as $label => $value)
            <div class="col-12 col-md-6">
              <div class="text-secondary small">{{ $label }}</div>
              <div class="fw-semibold">{{ $value ?: '-' }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h5 fw-bold mb-3">All Form Data</h2>
        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <tbody>
              @foreach (($application->payload ?? []) as $key => $value)
                <tr>
                  <th style="width: 220px;">{{ $key }}</th>
                  <td><pre class="mb-0 bg-light p-2 rounded">{{ is_array($value) ? json_encode($value, JSON_PRETTY_PRINT) : ($value ?: '-') }}</pre></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    @if ($application->isPending())
      <div class="card border-0 shadow-sm">
        <div class="card-body d-flex flex-column flex-md-row gap-2 justify-content-end">
          <form method="POST" action="{{ route('applications.reject', $application) }}" class="me-md-auto">
            @csrf
            <input type="text" name="review_note" class="form-control mb-2" placeholder="Reject note, optional">
            <button type="submit" class="btn btn-outline-danger">Reject</button>
          </form>

          <form method="POST" action="{{ route('applications.accept', $application) }}">
            @csrf
            <button type="submit" class="btn btn-success">Accept and Save</button>
          </form>
        </div>
      </div>
    @endif
  </main>
</body>
</html>
