(function () {
    'use strict';

    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.getElementById('togglePassword');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    if (passwordInput && togglePasswordButton) {
        togglePasswordButton.addEventListener('click', function () {
            const inputType = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', inputType);

            const isVisible = inputType === 'text';
            if (eyeOpen) {
                eyeOpen.classList.toggle('d-none', isVisible);
            }
            if (eyeClosed) {
                eyeClosed.classList.toggle('d-none', !isVisible);
            }

            togglePasswordButton.setAttribute('title', isVisible ? 'Hide password' : 'Show password');
        });
    }

    const loginForm = document.querySelector('form');
    const signInButton = document.querySelector('.btn-signin');
    if (loginForm && signInButton) {
        loginForm.addEventListener('submit', function () {
            signInButton.disabled = true;
            signInButton.classList.add('loading');
            signInButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing in...';
        });
    }
})();
