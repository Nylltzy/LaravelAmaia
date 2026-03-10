(function () {
  const normalize = (value) => (value || '').split('/').pop().toLowerCase();
  const current = normalize(window.location.pathname) || 'tenant';

  document.querySelectorAll('.sidebar-link').forEach((link) => {
    if (normalize(link.getAttribute('href')) === current) {
      link.classList.add('active');
    }
  });

  const notificationBtn = document.getElementById('notificationBtn');
  if (!notificationBtn) {
    return;
  }

  const notificationDate = 'March 8, 2026';
  const notificationText = "Tenant contract ended on " + notificationDate + ".";
  let notificationPopover = null;

  notificationBtn.addEventListener('click', function () {
    const dot = notificationBtn.querySelector('.notification-dot');
    if (dot) {
      dot.style.display = 'none';
    }

    if (!window.bootstrap || !window.bootstrap.Popover) {
      window.alert(notificationText);
      return;
    }

    if (!notificationPopover) {
      notificationPopover = new window.bootstrap.Popover(notificationBtn, {
        container: 'body',
        html: true,
        placement: 'bottom',
        trigger: 'manual',
        title: 'Contract Alert',
        content: '<div class="small">' + notificationText + '</div>',
        sanitize: false,
      });
    }

    const isVisible = notificationBtn.getAttribute('aria-describedby');
    if (isVisible) {
      notificationPopover.hide();
      return;
    }

    notificationPopover.show();
  });
})();
