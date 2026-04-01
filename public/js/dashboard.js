document.addEventListener('DOMContentLoaded', function () {
  const occupiedElement = document.getElementById('dashOccupied');
  const vacantElement = document.getElementById('dashVacant');
  const rateElement = document.getElementById('dashOccupancyRate');
  const absoluteTimeElements = Array.from(document.querySelectorAll('.activity-time-absolute[data-created-at]'));
  const relativeTimeElements = Array.from(document.querySelectorAll('.activity-time-relative[data-created-at]'));

  function parseCount(element) {
    if (!element) {
      return 0;
    }

    const raw = (element.textContent || '').replace(/[^\d.-]/g, '');
    const value = Number(raw);

    return Number.isFinite(value) ? value : 0;
  }

  function updateOccupancyRate() {
    if (!occupiedElement || !vacantElement || !rateElement) {
      return;
    }

    const occupied = parseCount(occupiedElement);
    const vacant = parseCount(vacantElement);
    const total = occupied + vacant;

    if (total <= 0) {
      rateElement.textContent = '-';
      return;
    }

    const percent = (occupied / total) * 100;
    rateElement.textContent = percent.toFixed(1) + '%';
  }

  function parseActivityDate(value) {
    if (!value) {
      return null;
    }

    const parsed = new Date(value);

    if (Number.isNaN(parsed.getTime())) {
      return null;
    }

    return parsed;
  }

  function formatRelativeTime(targetDate) {
    const relativeFormatter = new Intl.RelativeTimeFormat(undefined, { numeric: 'auto' });
    const divisions = [
      { amount: 60, unit: 'second' },
      { amount: 60, unit: 'minute' },
      { amount: 24, unit: 'hour' },
      { amount: 7, unit: 'day' },
      { amount: 4.34524, unit: 'week' },
      { amount: 12, unit: 'month' },
      { amount: Number.POSITIVE_INFINITY, unit: 'year' },
    ];

    let duration = (targetDate.getTime() - Date.now()) / 1000;

    for (const division of divisions) {
      if (Math.abs(duration) < division.amount) {
        return relativeFormatter.format(Math.round(duration), division.unit);
      }

      duration /= division.amount;
    }

    return relativeFormatter.format(Math.round(duration), 'year');
  }

  function updateActivityTimes() {
    if (absoluteTimeElements.length === 0 && relativeTimeElements.length === 0) {
      return;
    }

    const absoluteFormatter = new Intl.DateTimeFormat(undefined, {
      month: 'short',
      day: '2-digit',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    });

    absoluteTimeElements.forEach(function (element) {
      const parsed = parseActivityDate(element.getAttribute('data-created-at'));
      element.textContent = parsed ? absoluteFormatter.format(parsed) : '-';
    });

    relativeTimeElements.forEach(function (element) {
      const parsed = parseActivityDate(element.getAttribute('data-created-at'));
      element.textContent = parsed ? formatRelativeTime(parsed) : '-';
    });
  }

  updateOccupancyRate();

  if (occupiedElement && vacantElement) {
    const observer = new MutationObserver(updateOccupancyRate);
    observer.observe(occupiedElement, { characterData: true, childList: true, subtree: true });
    observer.observe(vacantElement, { characterData: true, childList: true, subtree: true });
  }

  updateActivityTimes();
  setInterval(updateActivityTimes, 60000);
});

