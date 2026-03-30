document.addEventListener('DOMContentLoaded', function () {
  const occupiedElement = document.getElementById('dashOccupied');
  const vacantElement = document.getElementById('dashVacant');
  const rateElement = document.getElementById('dashOccupancyRate');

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
      rateElement.textContent = '—';
      return;
    }

    const percent = (occupied / total) * 100;
    rateElement.textContent = percent.toFixed(1) + '%';
  }

  updateOccupancyRate();

  if (occupiedElement && vacantElement) {
    const observer = new MutationObserver(updateOccupancyRate);
    observer.observe(occupiedElement, { characterData: true, childList: true, subtree: true });
    observer.observe(vacantElement, { characterData: true, childList: true, subtree: true });
  }
});
