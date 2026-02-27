(function () {
  const normalize = (value) => (value || '').split('/').pop().toLowerCase();
  const current = normalize(window.location.pathname) || 'tenant';

  document.querySelectorAll('.sidebar-link').forEach((link) => {
    if (normalize(link.getAttribute('href')) === current) {
      link.classList.add('active');
    }
  });
})();
