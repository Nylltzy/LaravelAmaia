<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Amaia RMS - Login</title>
    <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('static/amaia_logo.png') }}">
</head>
<body class="login-page">
    <div class="login-hero">
        <div class="login-overlay"></div>
        <div class="container min-vh-100 d-flex align-items-center justify-content-center position-relative py-5">
            <div class="login-card glass-card">
                                <div class="text-center mb-4">
                    <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" class="brand-logo">
                </div>
                <h1 class="login-title text-center mb-4">LOGIN</h1>

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="visually-hidden" for="email">Email</label>
                        <input id="email" name="email" type="email" class="form-control pill-input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
                        @error('email')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="visually-hidden" for="password">Password</label>
                        <div class="input-group pill-group">
                            <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" aria-label="Password" required>
                            <button id="togglePassword" class="btn btn-eye" type="button" tabindex="-1" title="Show password">
                                <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/>
                                    <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" fill="#fff"/>
                                </svg>
                                <svg id="eyeClosed" class="d-none" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M13.359 11.238C14.112 10.5 15 9.314 15 8s-3-5.5-8-5.5a7.14 7.14 0 0 0-2.037.31l1.312 1.312A4.5 4.5 0 0 1 13.359 11.238z"/>
                                    <path d="M11.297 9.176a3 3 0 0 1-4.473-4.473l4.473 4.473z"/>
                                    <path d="M3.35 1.146L1.146 3.35l2.122 2.122A7.136 7.136 0 0 0 1 8c0 1.314.888 2.5 1.641 3.238C4.11 13.053 6.645 14.5 8 14.5c.708 0 1.37-.108 1.977-.308l1.667 1.667 2.204-2.204L3.35 1.146z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="form-check small">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                    </div>
                    <div class="d-grid mt-2">
                        <button type="submit" class="btn btn-signin text-white">SIGN IN</button>
                    </div>
                    <div class="text-center mt-3 login-footer">
                        <a href="{{ url('/forgot-password') }}">Forgot password?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/login.js') }}"></script>
    <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
