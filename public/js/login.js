(function(){
    'use strict';
    const pwd = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    if (!pwd || !toggle) return;
    toggle.addEventListener('click', function(){
        const type = pwd.getAttribute('type') === 'password' ? 'text' : 'password';
        pwd.setAttribute('type', type);
        const isVisible = type === 'text';
        if (eyeOpen) eyeOpen.classList.toggle('d-none', isVisible);
        if (eyeClosed) eyeClosed.classList.toggle('d-none', !isVisible);
        toggle.setAttribute('title', isVisible ? 'Hide password' : 'Show password');
    });
    // allow Enter key inside password to submit if needed
    pwd.addEventListener('keydown', function(e){
        if (e.key === 'Enter') {
            e.preventDefault();
            const btn = document.querySelector('.btn-signin');
            if (btn) btn.click();
        }
    });

    // Sign-in button loading behaviour
    const signInBtn = document.querySelector('.btn-signin');
    const emailEl = document.getElementById('email');
    const emailHelp = document.getElementById('emailHelp');
    const pwdHelp = document.getElementById('pwdHelp');

    // touched flags — help messages are only shown after user interaction
    let touchedEmail = false;
    let touchedPwd = false;

    function isValidEmail(value){
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    function validateInputs() {
        const emailVal = emailEl ? emailEl.value.trim() : '';
        const pwdVal = pwd ? pwd.value : '';
        const emailOk = isValidEmail(emailVal);
        // show/hide per-field help only if field was touched
        if (emailHelp) {
            if (touchedEmail && (!emailVal || !emailOk)) {
                emailHelp.textContent = !emailVal ? 'Please enter your email.' : 'Please enter a valid email.';
                emailHelp.classList.remove('d-none');
            } else {
                emailHelp.classList.add('d-none');
            }
        }
        if (pwdHelp) {
            if (!pwdVal && touchedPwd) pwdHelp.classList.remove('d-none'); else pwdHelp.classList.add('d-none');
        }
        // enable sign-in only when both fields have values
        if (signInBtn) signInBtn.disabled = !(emailVal && emailOk && pwdVal);
    }

    if (emailEl) {
        emailEl.addEventListener('input', () => { validateInputs(); });
        emailEl.addEventListener('blur', () => { touchedEmail = true; validateInputs(); });
    }
    if (pwd) {
        pwd.addEventListener('input', () => { validateInputs(); });
        pwd.addEventListener('blur', () => { touchedPwd = true; validateInputs(); });
    }
    // run once to set initial button state (no warnings shown because touched=false)
    validateInputs();
    if (signInBtn) {
        signInBtn.addEventListener('click', function() {
            if (this.disabled) return;
            const originalHtml = this.innerHTML;
            const authMessage = document.getElementById('authMessage');
            if (authMessage) authMessage.innerHTML = '';

            // show loading state
            this.disabled = true;
            this.classList.add('loading');
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing in...';

            // simulate async authentication (replace with real AJAX/fetch)
            setTimeout(() => {
                const emailEl = document.getElementById('email');
                const email = emailEl ? emailEl.value.trim() : '';
                const pwdVal = pwd.value || '';

                // Simple client-side check for demo purposes. Change to server-side check.
                const DEMO_PASSWORD = 'demo';
                if (!email || !isValidEmail(email) || !pwdVal) {
                    if (authMessage) authMessage.innerHTML = '<div class="alert alert-warning py-2" role="alert">Please enter a valid email and password.</div>';
                    this.innerHTML = originalHtml;
                    this.disabled = false;
                    this.classList.remove('loading');
                    return;
                }

                if (pwdVal !== DEMO_PASSWORD) {
                    // incorrect password
                    if (authMessage) authMessage.innerHTML = '<div class="alert alert-danger py-2" role="alert">Incorrect password.</div>';
                    this.innerHTML = originalHtml;
                    this.disabled = false;
                    this.classList.remove('loading');
                    pwd.focus();
                    return;
                }

                // success (demo) — redirect or show success message
                if (authMessage) authMessage.innerHTML = '<div class="alert alert-success py-2" role="alert">Signed in — redirecting...</div>';
                setTimeout(() => {
                    // in a real app, redirect to dashboard
                    window.location.href = '/tenant';
                }, 700);

            }, 1000);
        });
    }
})();
