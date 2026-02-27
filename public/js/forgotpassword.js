(function(){
    'use strict';
    const emailEl = document.getElementById('email');
    const emailHelp = document.getElementById('emailHelp');
    const continueBtn = document.getElementById('continueBtn');
    const authMessage = document.getElementById('authMessage');

    function isValidEmail(v){
        return typeof v === 'string' && v.indexOf('@') > 0 && v.indexOf('.') > v.indexOf('@') + 1;
    }

    let touchedEmail = false;

    function validate(){
        const value = emailEl ? emailEl.value.trim() : '';
        if (emailHelp) {
            if (!value && touchedEmail) emailHelp.classList.remove('d-none'); else if (value && !isValidEmail(value) && touchedEmail) emailHelp.classList.remove('d-none'); else emailHelp.classList.add('d-none');
        }
        if (continueBtn) continueBtn.disabled = !value || !isValidEmail(value);
    }

    if (emailEl){
        emailEl.addEventListener('input', validate);
        emailEl.addEventListener('blur', function(){ touchedEmail = true; validate(); });
    }

    if (continueBtn){
        continueBtn.addEventListener('click', function(){
            if (this.disabled) return;
            if (authMessage) authMessage.innerHTML = '';
            const original = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending...';

            // simulate async send
            setTimeout(() => {
                const email = emailEl ? emailEl.value.trim() : '';
                if (!email || !isValidEmail(email)){
                    if (authMessage) authMessage.innerHTML = '<div class="alert alert-danger py-2">Please enter a valid email address.</div>';
                    this.innerHTML = original; this.disabled = false; return;
                }
                // instead of only showing a message, open the verification modal
                const verifyModalEl = document.getElementById('verifyModal');
                const verifyEmailEl = document.getElementById('verifyEmail');
                const verifyCodeEl = document.getElementById('verifyCode');
                if (verifyEmailEl) {
                    // obfuscate local part
                    const atIdx = email.indexOf('@');
                    let ob = email;
                    if (atIdx > 1) {
                        const name = email.slice(0, atIdx);
                        const domain = email.slice(atIdx);
                        const visible = Math.max(1, Math.floor(name.length / 3));
                        ob = '*'.repeat(name.length - visible) + name.slice(-visible) + domain;
                    }
                    verifyEmailEl.textContent = ob;
                }
                if (verifyCodeEl) verifyCodeEl.value = '';
                if (verifyModalEl && typeof bootstrap !== 'undefined') {
                    const modal = new bootstrap.Modal(verifyModalEl);
                    modal.show();
                } else {
                    // fallback: show a success message
                    if (authMessage) authMessage.innerHTML = '<div class="alert alert-success py-2">Verification code sent.</div>';
                }

                // restore continue button
                setTimeout(() => { this.innerHTML = original; this.disabled = false; }, 500);

                // wire up modal buttons (verify/resend)
                const verifyBtn = document.getElementById('verifyBtn');
                const resendBtn = document.getElementById('resendBtn');
                const verifyMsgArea = document.getElementById('verifyMessageArea');
                if (verifyBtn) {
                    verifyBtn.addEventListener('click', function(){
                        const code = (verifyCodeEl && verifyCodeEl.value || '').trim();
                        if (!code) {
                            if (verifyMsgArea) verifyMsgArea.innerHTML = '<div class="alert alert-warning py-2">Please enter the verification code.</div>';
                            return;
                        }
                        // demo check: code is '123456'
                        verifyBtn.disabled = true;
                        verifyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Verifying...';
                        setTimeout(() => {
                            if (code === '123456') {
                                if (verifyMsgArea) verifyMsgArea.innerHTML = '<div class="alert alert-success py-2">Code verified — opening password reset...</div>';
                                // hide verify modal and show reset modal
                                try {
                                    const verifyInstance = bootstrap.Modal.getOrCreateInstance(verifyModalEl);
                                    verifyInstance.hide();
                                } catch (e) { /* ignore */ }
                                const resetModalEl = document.getElementById('resetModal');
                                if (resetModalEl && typeof bootstrap !== 'undefined') {
                                    const resetModal = bootstrap.Modal.getOrCreateInstance(resetModalEl);
                                    resetModal.show();
                                    // focus new password field
                                    setTimeout(() => {
                                        const newPwd = document.getElementById('newPassword');
                                        if (newPwd) newPwd.focus();
                                    }, 200);

                                    // wire reset button
                                    const resetBtn = document.getElementById('resetBtn');
                                    const resetMsgArea = document.getElementById('resetMessageArea');
                                    if (resetBtn) {
                                        resetBtn.onclick = function() {
                                            const newPwd = document.getElementById('newPassword');
                                            const confirmPwd = document.getElementById('confirmPassword');
                                            const np = newPwd ? (newPwd.value||'').trim() : '';
                                            const cp = confirmPwd ? (confirmPwd.value||'').trim() : '';
                                            if (!np || !cp) {
                                                if (resetMsgArea) resetMsgArea.innerHTML = '<div class="alert alert-warning py-2">Please enter and confirm your new password.</div>';
                                                return;
                                            }
                                            if (np !== cp) {
                                                if (resetMsgArea) resetMsgArea.innerHTML = '<div class="alert alert-danger py-2">Passwords do not match.</div>';
                                                return;
                                            }
                                            // simulate save
                                            const prev = this.innerHTML;
                                            this.disabled = true;
                                            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Resetting...';
                                            setTimeout(() => {
                                                if (resetMsgArea) resetMsgArea.innerHTML = '<div class="alert alert-success py-2">Password reset successful. Redirecting to login...</div>';
                                                setTimeout(() => { window.location.href = '/login'; }, 900);
                                            }, 900);
                                        };
                                    }
                                }
                            } else {
                                if (verifyMsgArea) verifyMsgArea.innerHTML = '<div class="alert alert-danger py-2">Incorrect verification code.</div>';
                                verifyBtn.disabled = false;
                                verifyBtn.innerHTML = 'Verify Code';
                            }
                        }, 900);
                    });
                }
                if (resendBtn) {
                    resendBtn.addEventListener('click', function(){
                        if (this.disabled) return;
                        const prev = this.innerHTML;
                        this.disabled = true;
                        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Resending';
                        setTimeout(() => {
                            if (verifyMsgArea) verifyMsgArea.innerHTML = '<div class="alert alert-info py-2">Verification code resent.</div>';
                            this.innerHTML = prev;
                            this.disabled = false;
                        }, 900);
                    });
                }

            }, 900);
        });
    }

    // initial validate (keep button disabled until valid)
    validate();
})();
