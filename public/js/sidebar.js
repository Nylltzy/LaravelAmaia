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

  const tenantName = '{nameoftenant}';
  const contractEndDate = '{tenantcontractdateend}';
  const notificationText = "The Tenant " + tenantName + " will end on " + contractEndDate + ".";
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
        title: 'Contract Ending Soon',
        content:
          '<div class="alert alert-warning mb-0 small" role="alert">'
          + '<div class="fw-semibold">Ends in 24 hours</div>'
          + '<div>' + notificationText + '</div>'
          + '</div>',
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