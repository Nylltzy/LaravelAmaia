(function(){
    'use strict';

    const RESEND_COOLDOWN_SECONDS = 59;

    const emailEl = document.getElementById('email');
    const emailHelp = document.getElementById('emailHelp');
    const continueBtn = document.getElementById('continueBtn');
    const authMessage = document.getElementById('authMessage');

    const verifyModalEl = document.getElementById('verifyModal');
    const verifyEmailEl = document.getElementById('verifyEmail');
    const verifyCodeEl = document.getElementById('verifyCode');
    const verifyBtn = document.getElementById('verifyBtn');
    const resendBtn = document.getElementById('resendBtn');
    const verifyMsgArea = document.getElementById('verifyMessageArea');

    const resetModalEl = document.getElementById('resetModal');
    const resetBtn = document.getElementById('resetBtn');
    const resetMsgArea = document.getElementById('resetMessageArea');
    const newPwdEl = document.getElementById('newPassword');
    const confirmPwdEl = document.getElementById('confirmPassword');

    let resendTimer = null;
    let resendSecondsLeft = 0;
    let touchedEmail = false;
    let currentEmail = '';
    let verifiedCode = '';

    function isValidEmail(v){
        return typeof v === 'string' && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    }

    function validate(){
        const value = emailEl ? emailEl.value.trim() : '';
        if (emailHelp) {
            if (!value && touchedEmail) emailHelp.classList.remove('d-none');
            else if (value && !isValidEmail(value) && touchedEmail) emailHelp.classList.remove('d-none');
            else emailHelp.classList.add('d-none');
        }
        if (continueBtn) continueBtn.disabled = !value || !isValidEmail(value);
    }

    function clearResendTimer(){
        if (resendTimer) {
            clearInterval(resendTimer);
            resendTimer = null;
        }
    }

    function updateResendButtonState(){
        if (!resendBtn) return;
        if (resendSecondsLeft > 0) {
            resendBtn.disabled = true;
            resendBtn.textContent = `Resend (${resendSecondsLeft}s)`;
            return;
        }
        resendBtn.disabled = false;
        resendBtn.textContent = 'Resend';
    }

    function startResendCooldown(){
        clearResendTimer();
        resendSecondsLeft = RESEND_COOLDOWN_SECONDS;
        updateResendButtonState();

        resendTimer = setInterval(() => {
            resendSecondsLeft -= 1;
            if (resendSecondsLeft <= 0) {
                resendSecondsLeft = 0;
                clearResendTimer();
            }
            updateResendButtonState();
        }, 1000);
    }

    function obfuscateEmail(email){
        const atIdx = email.indexOf('@');
        if (atIdx <= 1) return email;
        const name = email.slice(0, atIdx);
        const domain = email.slice(atIdx);
        const visible = Math.max(1, Math.floor(name.length / 3));
        return '*'.repeat(name.length - visible) + name.slice(-visible) + domain;
    }

    async function postJson(url, payload){
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload || {}),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            const errs = data.errors ? Object.values(data.errors).flat().join(' ') : '';
            let msg = data.message || 'Unable to complete request.';
            if (errs) {
                if (errs.trim() === msg.trim()) {
                    msg = `${msg} Please try again.`;
                } else {
                    msg = `${msg} ${errs}`;
                }
            }
            throw new Error(msg);
        }
        return data;
    }

    function setAuthMessage(html){
        if (authMessage) authMessage.innerHTML = html || '';
    }

    function showVerifyModal(expires){
        if (verifyEmailEl) verifyEmailEl.textContent = obfuscateEmail(currentEmail);
        if (verifyCodeEl) verifyCodeEl.value = '';
        if (verifyMsgArea) verifyMsgArea.innerHTML = expires ? `<div class="alert alert-info py-2">We sent a 6-digit code. It expires in ${expires} minutes.</div>` : '';
        if (verifyModalEl && typeof bootstrap !== 'undefined') {
            bootstrap.Modal.getOrCreateInstance(verifyModalEl).show();
        }
    }

    function showResetModal(){
        if (resetMsgArea) resetMsgArea.innerHTML = '';
        if (resetModalEl && typeof bootstrap !== 'undefined') {
            const modal = bootstrap.Modal.getOrCreateInstance(resetModalEl);
            modal.show();
            setTimeout(() => { if (newPwdEl) newPwdEl.focus(); }, 150);
        }
    }

    if (emailEl){
        emailEl.addEventListener('input', validate);
        emailEl.addEventListener('blur', function(){ touchedEmail = true; validate(); });
    }

    if (continueBtn){
        continueBtn.addEventListener('click', async function(){
            if (this.disabled) return;
            setAuthMessage('');
            const email = emailEl ? emailEl.value.trim() : '';
            touchedEmail = true;
            validate();
            if (!isValidEmail(email)){
                setAuthMessage('<div class="alert alert-danger py-2">Please enter a valid email address.</div>');
                return;
            }

            currentEmail = email;
            verifiedCode = '';

            const original = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending...';

            try {
                const payload = await postJson('/api/auth/password/code', { email });
                showVerifyModal(payload.expires_in_minutes);
                startResendCooldown();
            } catch (err) {
                setAuthMessage(`<div class="alert alert-danger py-2">${err.message}</div>`);
            } finally {
                this.innerHTML = original;
                this.disabled = false;
            }
        });
    }

    if (verifyBtn){
        verifyBtn.addEventListener('click', async function(){
            if (!currentEmail) return;
            const code = (verifyCodeEl && verifyCodeEl.value || '').trim();
            if (!code){
                if (verifyMsgArea) verifyMsgArea.innerHTML = '<div class="alert alert-warning py-2">Please enter the verification code.</div>';
                return;
            }
            if (!/^\d{6}$/.test(code)){
                if (verifyMsgArea) verifyMsgArea.innerHTML = '<div class="alert alert-warning py-2">Verification code must be 6 digits.</div>';
                return;
            }

            const original = this.textContent;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Verifying...';

            try {
                await postJson('/api/auth/password/code/verify', { email: currentEmail, code });
                verifiedCode = code;
                if (verifyMsgArea) verifyMsgArea.innerHTML = '<div class="alert alert-success py-2">Code verified. You can reset your password.</div>';
                if (verifyModalEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(verifyModalEl).hide();
                }
                showResetModal();
            } catch (err) {
                if (verifyMsgArea) verifyMsgArea.innerHTML = `<div class="alert alert-danger py-2">${err.message}</div>`;
            } finally {
                this.disabled = false;
                this.textContent = original;
            }
        });
    }

    if (resendBtn){
        resendBtn.addEventListener('click', async function(){
            if (this.disabled || !currentEmail) return;
            const original = this.textContent;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Resending...';

            try {
                await postJson('/api/auth/password/code', { email: currentEmail });
                if (verifyMsgArea) verifyMsgArea.innerHTML = '<div class="alert alert-info py-2">Verification code resent.</div>';
                startResendCooldown();
            } catch (err) {
                if (verifyMsgArea) verifyMsgArea.innerHTML = `<div class="alert alert-danger py-2">${err.message}</div>`;
            } finally {
                this.innerHTML = original;
                this.disabled = false;
            }
        });
    }

    if (resetBtn){
        resetBtn.addEventListener('click', async function(){
            if (!currentEmail || !verifiedCode) {
                if (resetMsgArea) resetMsgArea.innerHTML = '<div class="alert alert-warning py-2">Please verify your code first.</div>';
                return;
            }
            const np = newPwdEl ? (newPwdEl.value || '').trim() : '';
            const cp = confirmPwdEl ? (confirmPwdEl.value || '').trim() : '';

            if (!np || !cp){
                if (resetMsgArea) resetMsgArea.innerHTML = '<div class="alert alert-warning py-2">Please enter and confirm your new password.</div>';
                return;
            }
            if (np.length < 8){
                if (resetMsgArea) resetMsgArea.innerHTML = '<div class="alert alert-warning py-2">Password must be at least 8 characters.</div>';
                return;
            }
            if (np !== cp){
                if (resetMsgArea) resetMsgArea.innerHTML = '<div class="alert alert-danger py-2">Passwords do not match.</div>';
                return;
            }

            const original = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Resetting...';

            try {
                await postJson('/api/auth/password/reset', {
                    email: currentEmail,
                    code: verifiedCode,
                    password: np,
                    password_confirmation: cp,
                });
                if (resetMsgArea) resetMsgArea.innerHTML = '<div class="alert alert-success py-2">Password reset successful. Redirecting to login...</div>';
                setTimeout(() => { window.location.href = '/login'; }, 900);
            } catch (err) {
                if (resetMsgArea) resetMsgArea.innerHTML = `<div class="alert alert-danger py-2">${err.message}</div>`;
            } finally {
                this.innerHTML = original;
                this.disabled = false;
            }
        });
    }

    updateResendButtonState();
    validate();
})();