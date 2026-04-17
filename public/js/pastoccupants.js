document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('pastoccupants-search');
  const towerSelect = document.getElementById('pastoccupants-tower');
  const typeSelect = document.getElementById('pastoccupants-type');
  const addBtn = document.getElementById('pastoccupants-add');
  const addTenantBtn = document.getElementById('pastoccupants-add-tenant');
  const addOwnerBtn = document.getElementById('pastoccupants-add-owner');
  const typeModalElement = document.getElementById('pastOccupantTypeModal');
  const typeModal = typeModalElement ? new bootstrap.Modal(typeModalElement) : null;
  const tableBody = document.getElementById('pastoccupants-table-body');

  if (!tableBody) {
    return;
  }

  const apiUrl = '/past-occupants/data';

  function setLoadingState(isLoading) {
    if (!tableBody) {
      return;
    }

    if (isLoading) {
      tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Loading past occupants...</td></tr>';
    }
  }

  function renderRows(records) {
    if (!tableBody) {
      return;
    }

    if (!Array.isArray(records) || records.length === 0) {
      tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No historical occupant records found.</td></tr>';
      return;
    }

    tableBody.innerHTML = records
      .map((occupant) => {
        const tower = occupant.tower || '—';
        const unitLabel = occupant.unitLabel || '—';
        const residentName = occupant.residentName || 'Unknown';
        const residentType = occupant.residentType || 'Tenant';
        const leaseType = occupant.leaseType || '—';
        const contractEnd = occupant.contractEnd || '—';

        return `
          <tr>
            <td>${tower} / ${unitLabel}</td>
            <td>${residentName}</td>
            <td>${residentType}</td>
            <td>${leaseType}</td>
            <td>${contractEnd}</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-secondary" type="button">View</button>
            </td>
          </tr>
        `;
      })
      .join('');
  }

  async function fetchPastOccupants() {
    setLoadingState(true);

    const query = new URLSearchParams();

    if (searchInput && searchInput.value.trim() !== '') {
      query.set('search', searchInput.value.trim());
    }

    if (towerSelect && towerSelect.value) {
      query.set('tower', towerSelect.value);
    }

    if (typeSelect && typeSelect.value) {
      query.set('type', typeSelect.value);
    }

    try {
      const response = await fetch(`${apiUrl}?${query.toString()}`, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
        },
      });

      if (!response.ok) {
        throw new Error('Unable to load past occupants');
      }

      const records = await response.json();
      renderRows(records);
    } catch (error) {
      tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-danger py-4">Unable to load past occupants. Please try again.</td></tr>';
      // eslint-disable-next-line no-console
      console.error(error);
    }
  }

  function debounce(fn, delay) {
    let timeoutId;

    return function debounced(...args) {
      clearTimeout(timeoutId);
      timeoutId = window.setTimeout(() => fn.apply(this, args), delay);
    };
  }

  const debouncedFetch = debounce(fetchPastOccupants, 300);

  if (searchInput) {
    searchInput.addEventListener('input', debouncedFetch);
  }

  if (towerSelect) {
    towerSelect.addEventListener('change', fetchPastOccupants);
  }

  if (typeSelect) {
    typeSelect.addEventListener('change', fetchPastOccupants);
  }

  if (addBtn && typeModal) {
    addBtn.addEventListener('click', function () {
      typeModal.show();
    });
  }

  function navigateToResidentForm(residentType) {
    if (!typeModal) {
      return;
    }

    typeModal.hide();
    const path = residentType === 'Owner' ? '/owner' : '/tenant';
    window.location.href = `${path}?source=past-occupants`;
  }

  if (addTenantBtn) {
    addTenantBtn.addEventListener('click', function () {
      navigateToResidentForm('Tenant');
    });
  }

  if (addOwnerBtn) {
    addOwnerBtn.addEventListener('click', function () {
      navigateToResidentForm('Owner');
    });
  }

  fetchPastOccupants();
  window.setInterval(fetchPastOccupants, 60000);
});
