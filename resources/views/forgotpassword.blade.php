<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Amaia RMS - Forgot Password</title>
    <link rel="stylesheet" href="{{ asset('bootstrap_v5.3.8/css/bootstrap.min.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('static/amaia_logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/forgot.css') }}">
</head>
<body>
    <div class="page-bg">
        <div class="dark-overlay"></div>
        <div class="container-fluid h-100 d-flex align-items-center">
            <div class="row w-100">
                <div class="col-12 d-flex flex-column align-items-center justify-content-center">
                    <div class="branding text-center mb-3">
                        <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" class="brand-logo">
                    </div>
                    <div class="d-flex justify-content-center w-100">
                        <div class="support-card">
                            <h1 class="support-title">Admin Support</h1>
                            <p class="support-desc">Only administrators are authorized to access, control, and hold this system; any unauthorized attempt is strictly prohibited and may result in monitoring, suspension, or further administrative action without prior approval.</p>

                            <form class="mt-3" novalidate>
                                <div class="mb-3">
                                    <label class="form-label small">Enter your email</label>
                                    <input id="email" type="email" class="form-control input-rounded" placeholder="">
                                    <div id="emailHelp" class="form-text text-danger d-none">Please enter a valid email.</div>
                                </div>

                                <div class="d-flex gap-2 flex-wrap">
                                    <button id="continueBtn" type="button" class="btn btn-continue flex-fill">Continue</button>
                                    <a href="{{ route('login') }}" class="btn btn-outline-secondary flex-fill text-center">Back to Login</a>
                                </div>

                                <div id="authMessage" class="mt-3"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="verifyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 p-4">
                <div class="modal-body text-center">
                    <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" class="brand-logo mb-3">
                    <p id="verifyMessage" class="mb-3">Your verification code is sent to <span id="verifyEmail"></span>. Enter your verification code here.</p>

                    <div class="mb-3">
                        <input id="verifyCode" type="text" class="form-control input-rounded text-center" placeholder="Enter your verification code.">
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <button id="verifyBtn" class="btn btn-primary px-4">Verify Code</button>
                        <button id="resendBtn" class="btn btn-secondary px-3">Resend</button>
                    </div>

                    <div id="verifyMessageArea" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="resetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 p-4">
                <div class="modal-body text-center">
                    <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" class="brand-logo mb-3">
                    <h4 class="mb-3">Reset Password</h4>

                    <div class="mb-3 text-start">
                        <label class="form-label small">New Password</label>
                        <input id="newPassword" type="password" class="form-control input-rounded" placeholder="">
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label small">Confirm Password</label>
                        <input id="confirmPassword" type="password" class="form-control input-rounded" placeholder="">
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <button id="resetBtn" class="btn btn-success px-4">Reset Password</button>
                    </div>

                    <div id="resetMessageArea" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap_v5.3.8/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/forgotpassword.js') }}"></script>
</body>
</html>
