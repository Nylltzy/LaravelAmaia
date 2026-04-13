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

  const adminForm = document.getElementById('adminAccountCreateForm');
  const adminNameInput = document.getElementById('adminAccountName');
  const adminEmailInput = document.getElementById('adminAccountEmail');
  const adminPasswordInput = document.getElementById('adminAccountPassword');
  const adminRoleInput = document.getElementById('adminAccountRole');
  const adminCreateButton = document.getElementById('adminAccountCreateButton');

  function validateAdminField(input) {
    if (!input) {
      return true;
    }

    const value = input.value.trim();
    const invalid = value === '' || (input.type === 'email' && !input.checkValidity());
    input.classList.toggle('is-invalid', invalid);
    return !invalid;
  }

  function validateAdminAccountForm() {
    if (!adminForm) {
      return false;
    }

    return [adminNameInput, adminEmailInput, adminPasswordInput, adminRoleInput].every(function (input) {
      return validateAdminField(input);
    });
  }

  [adminNameInput, adminEmailInput, adminPasswordInput].forEach(function (input) {
    if (input) {
      input.addEventListener('input', function () {
        validateAdminField(input);
      });
    }
  });

  if (adminRoleInput) {
    adminRoleInput.addEventListener('change', function () {
      validateAdminField(adminRoleInput);
    });
  }

  if (adminForm) {
    adminForm.addEventListener('submit', function (event) {
      if (!validateAdminAccountForm()) {
        event.preventDefault();
        return;
      }

      if (adminCreateButton) {
        adminCreateButton.disabled = true;
        adminCreateButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Creating...';
      }
    });
  }

  const adminModalEl = document.getElementById('adminAccountCreateModal');

  if (adminModalEl) {
    adminModalEl.addEventListener('hidden.bs.modal', function () {
      if (adminCreateButton) {
        adminCreateButton.disabled = false;
        adminCreateButton.innerHTML = 'Create Account';
      }

      [adminNameInput, adminEmailInput, adminPasswordInput, adminRoleInput].forEach(function (input) {
        if (input) {
          input.classList.remove('is-invalid');
        }
      });
    });
  }
});
