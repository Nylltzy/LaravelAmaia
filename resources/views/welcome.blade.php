<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Amaia RMS') }}</title>

        <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">

        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background-color: #f8fafc;
                color: #111827;
            }
            .hero-card {
                border-radius: 28px;
                border: 1px solid #e5e7eb;
                background: #ffffff;
                box-shadow: 0 24px 80px rgba(15, 23, 42, 0.08);
            }
            .accent-card {
                background: #ecfdf5;
                border-color: #d1fae5;
                border-radius: 24px;
            }
            .feature-badge {
                height: 40px;
                width: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 16px;
            }
            .feature-list li {
                margin-bottom: 0.75rem;
            }
        </style>
    </head>
    <body>
        <header class="container py-4 d-flex align-items-center justify-content-between">
            <a href="/" class="d-inline-flex align-items-center text-decoration-none">
                <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" height="44" class="me-3">
            </a>

            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill px-4 py-2">
                    Log in
                </a>
            @endif
        </header>

        <main class="container py-5">
            <div class="d-flex flex-column gap-5">
                <section class="mx-auto" style="max-width: 760px;">
                    <h1 class="display-6 fw-bold mt-3">Welcome to a modern community page built for residents and owners.</h1>
                    <p class="lead text-secondary mt-4">Our streamlined portal is designed to cater to both future residents and property owners.</p>
                </section>

                <section class="mx-auto w-100" style="max-width: 880px;">
                    <div class="hero-card p-4 p-xl-5">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="d-flex flex-column gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="feature-badge bg-success bg-opacity-10 text-success">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-building" viewBox="0 0 16 16">
                                                <path d="M16 14V1a1 1 0 0 0-1-1H1a1 1 0 0 0-1 1v13h16Z"/>
                                                <path d="M2 2h3v3H2V2Zm4 0h3v3H6V2Zm4 0h3v3h-3V2Z"/>
                                                <path d="M2 6h3v3H2V6Zm4 0h3v3H6V6Zm4 0h3v3h-3V6Z"/>
                                                <path d="M2 10h3v3H2v-3Zm4 0h3v3H6v-3Zm4 0h3v3h-3v-3Z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="mb-1 text-success text-uppercase small fw-semibold">Choose your journey</p>
                                        </div>
                                    </div>

                                    <p class="text-secondary">A secure portal for property managers to access tenant records and owner information with clean, consistent styling.</p>
                                </div>
                            </div>

                            <div class="col-12 accent-card p-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="p-4 border rounded-4">
                                            <div class="d-flex align-items-start gap-3 mb-3">
                                                <div class="feature-badge bg-success bg-opacity-10 text-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-person-check" viewBox="0 0 16 16">
                                                        <path d="M15.854 5.146a.5.5 0 0 0-.708 0L10 9.293 8.354 7.646a.5.5 0 1 0-.708.708L9.5 10.854l6-6a.5.5 0 0 0 0-.708Z"/>
                                                        <path d="M10 5a2 2 0 1 0-4 0 2 2 0 0 0 4 0Z"/>
                                                        <path d="M8 8a3 3 0 0 1 3 3v3H2v-3a3 3 0 0 1 3-3h3Z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="h6 fw-semibold mb-1">Apply as Tenant</h3>
                                                    <p class="mb-0 text-secondary small">Join a vibrant community in Amaia Steps Mandaue with seamless lease applications and dedicated tenant tools.</p>
                                                </div>
                                            </div>
                                            <ul class="feature-list list-unstyled small text-secondary mb-0">
                                                <li class="d-flex align-items-center gap-2"><span class="text-success">✓</span> Paperless Application</li>
                                                <li class="d-flex align-items-center gap-2"><span class="text-success">✓</span> Fast Process Application</li>
                                                <li class="d-flex align-items-center gap-2"><span class="text-success">✓</span> Property Manager Dashboard</li>
                                            </ul>
                                            <a href="{{ route('applications.create', ['type' => 'tenant']) }}" class="btn btn-success btn-lg rounded-pill w-100 mt-4">Get Started as Tenant</a>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="p-4 border rounded-4 bg-white">
                                            <div class="d-flex align-items-start gap-3 mb-3">
                                                <div class="feature-badge bg-danger bg-opacity-10 text-danger">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                                                        <path d="M7.293 1.5 1 6.002h1.5v7.5A1.5 1.5 0 0 0 4 15h3v-4h2v4h3a1.5 1.5 0 0 0 1.5-1.5v-7.5H15L8.707 1.5a1 1 0 0 0-1.414 0Z"/>
                                                        <path d="M11.854 10.854a.5.5 0 0 0-.708-.708L9.5 11.793 8.354 10.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l2-2Z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="h6 fw-semibold mb-1">Apply as Owner</h3>
                                                    <p class="mb-0 text-secondary small">Secure your Amaia Steps Mandaue investment with professional property management and transparent tenant records.</p>
                                                </div>
                                            </div>
                                            <ul class="feature-list list-unstyled small text-secondary mb-0">
                                                <li class="d-flex align-items-center gap-2"><span class="text-danger">✓</span> Paperless Application</li>
                                                <li class="d-flex align-items-center gap-2"><span class="text-danger">✓</span> Fast Process Application</li>
                                                <li class="d-flex align-items-center gap-2"><span class="text-danger">✓</span> Property Manager Dashboard</li>
                                            </ul>
                                            <a href="{{ route('applications.create', ['type' => 'owner']) }}" class="btn btn-outline-success btn-lg rounded-pill w-100 mt-4">Register My Property</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
