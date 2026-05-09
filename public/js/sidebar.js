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

  const notificationDot = notificationBtn.querySelector('.notification-dot');
  let notificationPopover = null;

  const escapeHtml = (value) => String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');

  const getCsrfToken = () => {
    const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (metaToken) {
      return metaToken;
    }

    const formToken = document.querySelector('input[name="_token"]')?.value;
    return formToken || '';
  };

  const setNotificationDotVisibility = (visible) => {
    if (!notificationDot) {
      return;
    }

    notificationDot.style.display = visible ? 'block' : 'none';
  };

  const requestJson = async (url, options = {}) => {
    const response = await fetch(url, {
      credentials: 'same-origin',
      headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...(options.method && options.method !== 'GET'
          ? {
              'X-CSRF-TOKEN': getCsrfToken(),
              'Content-Type': 'application/json',
            }
          : {}),
        ...(options.headers || {}),
      },
      ...options,
    });

    if (!response.ok) {
      throw new Error('Request failed with status ' + response.status);
    }

    return response.json();
  };

  const formatDateTime = (isoValue) => {
    if (!isoValue) {
      return '';
    }

    const parsed = new Date(isoValue);
    if (Number.isNaN(parsed.getTime())) {
      return '';
    }

    return parsed.toLocaleString();
  };

  const iconForNotificationType = (type) => {
    switch ((type || '').toLowerCase()) {
      case 'tenant_contract_end_24h':
        return { icon: 'bi-hourglass-split', badgeClass: 'text-bg-warning' };
      case 'resident_application_review':
        return { icon: 'bi-clipboard-check', badgeClass: 'text-bg-success' };
      case 'payment_due_24h':
        return { icon: 'bi-cash-coin', badgeClass: 'text-bg-primary' };
      case 'announcement':
        return { icon: 'bi-megaphone', badgeClass: 'text-bg-info' };
      case 'system':
        return { icon: 'bi-gear', badgeClass: 'text-bg-secondary' };
      default:
        return { icon: 'bi-bell-fill', badgeClass: 'text-bg-success' };
    }
  };

  const buildNotificationAction = (notification) => {
    const notificationType = (notification?.type || '').toLowerCase();

    if (notificationType === 'resident_application_review') {
      const reviewUrl = notification?.payload?.review_url || '';
      if (!reviewUrl) {
        return '';
      }

      return (
        '<div class="mt-1">' +
        '<a class="btn btn-sm btn-outline-success py-0 px-2 lh-sm" style="font-size: 0.75rem;" href="' + escapeHtml(reviewUrl) + '">' +
        '<i class="bi bi-clipboard-check me-1" aria-hidden="true"></i>' +
        'Review' +
        '</a>' +
        '</div>'
      );
    }

    if (notificationType !== 'tenant_contract_end_24h') {
      return '';
    }

    const tenantId = Number(notification?.payload?.tenant_id || 0);
    const tenantIdAttr = Number.isInteger(tenantId) && tenantId > 0
      ? ' data-tenant-id="' + tenantId + '"'
      : '';

    return (
      '<div class="mt-1">' +
      '<button type="button" class="btn btn-sm btn-outline-success notification-update-contract-btn py-0 px-2 lh-sm" style="font-size: 0.75rem;"' + tenantIdAttr + '>' +
      '<i class="bi bi-pencil-square me-1" aria-hidden="true"></i>' +
      'Update Contract End' +
      '</button>' +
      '</div>'
    );
  };

  const buildNotificationContent = (notifications) => {
    if (!Array.isArray(notifications) || notifications.length === 0) {
      return '<div class="text-muted small"><i class="bi bi-bell-slash me-2"></i>No notifications right now.</div>';
    }

    const items = notifications
      .map((notification) => {
        const title = escapeHtml(notification.title || 'Notification');
        const body = escapeHtml(notification.body || '');
        const createdAt = escapeHtml(formatDateTime(notification.createdAt));
        const unreadClass = notification.isRead ? '' : 'fw-semibold';
        const { icon, badgeClass } = iconForNotificationType(notification.type);
        const actionButton = buildNotificationAction(notification);

        return (
          '<div class="mb-2 pb-2 border-bottom border-light-subtle d-flex align-items-start gap-2">' +
          '<span class="badge rounded-pill ' + badgeClass + ' mt-1"><i class="bi ' + icon + '"></i></span>' +
          '<div class="flex-grow-1">' +
          '<div class="small ' + unreadClass + '">' + title + '</div>' +
          (body ? '<div class="small text-muted">' + body + '</div>' : '') +
          (createdAt ? '<div class="small text-secondary mt-1">' + createdAt + '</div>' : '') +
          actionButton +
          '</div>' +
          '</div>'
        );
      })
      .join('');

    return '<div style="max-width: 320px; max-height: 280px; overflow-y: auto;">' + items + '</div>';
  };

  const hidePopover = () => {
    const bootstrapPopover = window.bootstrap?.Popover
      ? window.bootstrap.Popover.getInstance(notificationBtn)
      : null;

    const activePopover = notificationPopover || bootstrapPopover;

    if (!activePopover) {
      notificationBtn.removeAttribute('aria-describedby');
      return;
    }

    activePopover.hide();
    activePopover.dispose();
    notificationPopover = null;
    notificationBtn.removeAttribute('aria-describedby');
  };

  const clearStalePopoverState = () => {
    const describedBy = notificationBtn.getAttribute('aria-describedby');
    if (!describedBy) {
      return;
    }

    const popoverElement = document.getElementById(describedBy);
    if (!popoverElement) {
      notificationBtn.removeAttribute('aria-describedby');
    }
  };

  const loadUnreadCount = async () => {
    try {
      const payload = await requestJson('/api/notifications/unread-count');
      setNotificationDotVisibility((payload.unreadCount || 0) > 0);
    } catch (error) {
      setNotificationDotVisibility(false);
    }
  };

  const markAllAsRead = async () => {
    try {
      await requestJson('/api/notifications/read-all', {
        method: 'POST',
        body: JSON.stringify({}),
      });
    } catch (error) {
    }
  };

  notificationBtn.addEventListener('click', async function () {
    clearStalePopoverState();

    const isVisible = notificationBtn.getAttribute('aria-describedby');
    if (isVisible) {
      hidePopover();
      return;
    }

    let payload;

    try {
      payload = await requestJson('/api/notifications');
    } catch (error) {
      if (!window.bootstrap || !window.bootstrap.Popover) {
        window.alert('Unable to load notifications right now.');
        return;
      }

      payload = { data: [], unreadCount: 0 };
    }

    const notifications = Array.isArray(payload.data) ? payload.data : [];
    const unreadCount = Number(payload.unreadCount || 0);
    const content = buildNotificationContent(notifications);

    if (!window.bootstrap || !window.bootstrap.Popover) {
      const summary = notifications.length > 0 ? notifications.map((item) => item.title).join('\n') : 'No notifications right now.';
      window.alert(summary);

      if (unreadCount > 0) {
        setNotificationDotVisibility(false);
        markAllAsRead();
      }

      return;
    }

    hidePopover();

    notificationPopover = new window.bootstrap.Popover(notificationBtn, {
      container: 'body',
      html: true,
      placement: 'bottom',
      trigger: 'manual',
      title: 'Notifications',
      content,
      sanitize: false,
    });

    notificationPopover.show();

    if (unreadCount > 0) {
      setNotificationDotVisibility(false);
      markAllAsRead();
    }
  });

  document.addEventListener('click', function (event) {
    const updateContractBtn = event.target.closest('.notification-update-contract-btn');
    if (updateContractBtn) {
      event.preventDefault();
      hidePopover();

      const tenantId = Number(updateContractBtn.getAttribute('data-tenant-id') || 0);
      const params = new URLSearchParams({
        focus: 'contractEnd',
        source: 'notification',
      });

      if (Number.isInteger(tenantId) && tenantId > 0) {
        params.set('editTenantId', String(tenantId));
      }

      window.location.href = '/tenant?' + params.toString();
      return;
    }

    if (notificationBtn.contains(event.target)) {
      return;
    }

    const popoverElement = document.querySelector('.popover');
    if (popoverElement && popoverElement.contains(event.target)) {
      return;
    }

    hidePopover();
  });

  document.querySelectorAll('[data-sidebar-notification-trigger="true"]').forEach(function (trigger) {
    trigger.addEventListener('click', function (event) {
      event.preventDefault();
      notificationBtn.click();
    });
  });

  loadUnreadCount();
})();



