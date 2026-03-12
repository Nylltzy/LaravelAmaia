document.addEventListener('DOMContentLoaded', function () {
  const passwordInput = document.getElementById('password');
  const confirmInput = document.getElementById('password_confirmation');
  const feedback = document.getElementById('password_mismatch_feedback');

  function checkMatch() {
    if (!passwordInput || !confirmInput) return;
    const mismatch = confirmInput.value !== '' && passwordInput.value !== confirmInput.value;
    confirmInput.classList.toggle('is-invalid', mismatch);
    if (feedback) {
      feedback.classList.toggle('d-none', !mismatch);
    }
  }

  if (passwordInput && confirmInput) {
    passwordInput.addEventListener('input', checkMatch);
    confirmInput.addEventListener('input', checkMatch);
  }
});
