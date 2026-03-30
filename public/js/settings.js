document.addEventListener('DOMContentLoaded', function () {
  const passwordInput = document.getElementById('password');
  const confirmInput = document.getElementById('password_confirmation');
  const feedback = document.getElementById('password_mismatch_feedback');

  function checkMatch() {
    if (!passwordInput || !confirmInput) {
      return;
    }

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

  document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
    button.addEventListener('click', function () {
      const targetId = button.getAttribute('data-toggle-password');
      const input = targetId ? document.getElementById(targetId) : null;

      if (!input) {
        return;
      }

      const showing = input.getAttribute('type') === 'password';
      input.setAttribute('type', showing ? 'text' : 'password');

      const icon = button.querySelector('i');
      if (icon) {
        icon.classList.toggle('bi-eye', showing);
        icon.classList.toggle('bi-eye-slash', !showing);
      }
    });
  });
});
