document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('pastoccupants-search');
  const towerSelect = document.getElementById('pastoccupants-tower');
  const typeSelect = document.getElementById('pastoccupants-type');
  const addBtn = document.getElementById('pastoccupants-add');
  const addTenantBtn = document.getElementById('pastoccupants-add-tenant');
  const addOwnerBtn = document.getElementById('pastoccupants-add-owner');
  const typeModalElement = document.getElementById('pastOccupantTypeModal');
  const typeModal = typeModalElement ? new bootstrap.Modal(typeModalElement) : null;
  const detailsModalElement = document.getElementById('pastOccupantDetailsModal');
  const detailsModal = detailsModalElement ? new bootstrap.Modal(detailsModalElement) : null;
  const detailsState = document.getElementById('pastOccupantDetailsState');
  const detailsContent = document.getElementById('pastOccupantDetailsContent');
  const detailsSub = document.getElementById('pastOccupantDetailsSub');
  const summaryFieldsContainer = document.getElementById('pastOccupantSummaryFields');
  const infoSectionsContainer = document.getElementById('pastOccupantInfoSections');
  const documentsList = document.getElementById('pastOccupantDocumentsList');
  const documentCount = document.getElementById('pastOccupantDocumentCount');
  const tableBody = document.getElementById('pastoccupants-table-body');

  if (!tableBody) {
    return;
  }

  const apiUrl = '/past-occupants/data';
  const detailsApiUrl = '/past-occupants/details';

  function escapeHtml(value) {
    return String(value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function valueOrFallback(value, fallback) {
    if (value === null || value === undefined || String(value).trim() === '') {
      return fallback;
    }

    return String(value).trim();
  }

  function formatPipeLines(value) {
    const lines = String(value || '')
      .split(/\r?\n/)
      .map((line) => line.trim())
      .filter(Boolean);

    if (!lines.length) {
      return '<div class="text-muted small">No details provided.</div>';
    }

    return `
      <ul class="mb-0 ps-3">
        ${lines
          .map((line) => {
            const parts = line
              .split('|')
              .map((part) => part.trim())
              .filter(Boolean);

            return `<li>${escapeHtml(parts.join(' - ') || line)}</li>`;
          })
          .join('')}
      </ul>
    `;
  }

  function showDetailsState(message, isError) {
    if (!detailsState || !detailsContent) {
      return;
    }

    detailsState.classList.remove('d-none', 'text-danger', 'text-muted');
    detailsState.classList.add(isError ? 'text-danger' : 'text-muted');
    detailsState.textContent = message;
    detailsContent.classList.add('d-none');
  }

  function showDetailsContent() {
    if (!detailsState || !detailsContent) {
      return;
    }

    detailsState.classList.add('d-none');
    detailsContent.classList.remove('d-none');
  }

  function setLoadingState(isLoading) {
    if (!tableBody) {
      return;
    }

    if (isLoading) {
      tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Loading past occupants...</td></tr>';
    }
  }

  function renderRows(records) {
    if (!tableBody) {
      return;
    }

    if (!Array.isArray(records) || records.length === 0) {
      tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No historical occupant records found.</td></tr>';
      return;
    }

    tableBody.innerHTML = records
      .map((occupant) => {
        const tower = valueOrFallback(occupant.tower, '-');
        const unitLabel = valueOrFallback(occupant.unitLabel, '-');
        const residentName = valueOrFallback(occupant.residentName, 'Unknown');
        const residentType = valueOrFallback(occupant.residentType, 'Tenant');
        const residentTypeKey = valueOrFallback(occupant.residentTypeKey, residentType.toLowerCase());
        const residentId = valueOrFallback(occupant.residentId, '');
        const leaseType = valueOrFallback(occupant.leaseType, '-');
        const contractEnd = valueOrFallback(occupant.contractEnd, '-');

        return `
          <tr>
            <td>${escapeHtml(tower)}</td>
            <td>${escapeHtml(unitLabel)}</td>
            <td>${escapeHtml(residentName)}</td>
            <td>${escapeHtml(residentType)}</td>
            <td>${escapeHtml(leaseType)}</td>
            <td>${escapeHtml(contractEnd)}</td>
            <td class="text-end">
              <button
                class="btn btn-sm btn-outline-secondary pastoccupants-view-btn"
                type="button"
                data-resident-id="${escapeHtml(residentId)}"
                data-resident-type="${escapeHtml(residentTypeKey)}"
              >
                View
              </button>
            </td>
          </tr>
        `;
      })
      .join('');
  }

  function renderSummaryFields(fields) {
    if (!summaryFieldsContainer) {
      return;
    }

    summaryFieldsContainer.innerHTML = (Array.isArray(fields) ? fields : [])
      .map((field) => {
        return `
          <div class="col-12 col-md-6">
            <div class="small text-muted fw-semibold mb-1">${escapeHtml(field.label || 'Field')}</div>
            <div>${escapeHtml(valueOrFallback(field.value, '-'))}</div>
          </div>
        `;
      })
      .join('');
  }

  function renderInfoSections(sections) {
    if (!infoSectionsContainer) {
      return;
    }

    const normalizedSections = (Array.isArray(sections) ? sections : [])
      .map((section) => {
        const fields = Array.isArray(section.fields)
          ? section.fields.filter((field) => {
              return field && field.value !== null && field.value !== undefined && String(field.value).trim() !== '';
            })
          : [];

        return {
          title: section.title,
          fields,
        };
      })
      .filter((section) => section.fields.length > 0);

    if (!normalizedSections.length) {
      infoSectionsContainer.innerHTML = '<div class="text-muted small">No additional occupant details available.</div>';
      return;
    }

    infoSectionsContainer.innerHTML = normalizedSections
      .map((section) => {
        return `
          <section class="border-top pt-3">
            <h6 class="fw-semibold mb-3">${escapeHtml(section.title || 'Details')}</h6>
            <div class="row g-3">
              ${section.fields
                .map((field) => {
                  const value = String(field.value || '');
                  const hasMultipleLines = /\r|\n/.test(value);

                  return `
                    <div class="col-12">
                      <div class="small text-muted fw-semibold mb-1">${escapeHtml(field.label || 'Field')}</div>
                      <div>${hasMultipleLines ? formatPipeLines(value) : escapeHtml(value)}</div>
                    </div>
                  `;
                })
                .join('')}
            </div>
          </section>
        `;
      })
      .join('');
  }

  function renderDocuments(documents) {
    if (!documentsList || !documentCount) {
      return;
    }

    const records = Array.isArray(documents) ? documents : [];
    documentCount.textContent = String(records.length);

    if (!records.length) {
      documentsList.innerHTML = '<div class="text-muted">No documents uploaded for this historical record.</div>';
      return;
    }

    documentsList.innerHTML = records
      .map((document) => {
        const title = valueOrFallback(document.title, 'Untitled document');
        const category = valueOrFallback(document.category, 'General');
        const type = valueOrFallback(document.type, 'FILE');
        const uploaded = valueOrFallback(document.uploaded, 'Unknown date');
        const description = valueOrFallback(document.description, '');
        const downloadUrl = valueOrFallback(document.downloadUrl, '#');

        return `
          <div class="list-group-item px-0">
            <div class="d-flex align-items-start justify-content-between gap-3">
              <div>
                <div class="fw-semibold">${escapeHtml(title)}</div>
                <div class="small text-muted">${escapeHtml(category)} | ${escapeHtml(type)} | ${escapeHtml(uploaded)}</div>
                ${description ? `<div class="small text-muted mt-1">${escapeHtml(description)}</div>` : ''}
              </div>
              <a class="btn btn-sm btn-outline-primary flex-shrink-0" href="${escapeHtml(downloadUrl)}" target="_blank" rel="noopener noreferrer">Open</a>
            </div>
          </div>
        `;
      })
      .join('');
  }

  async function openDetails(residentType, residentId) {
    if (!detailsModal || !residentType || !residentId) {
      return;
    }

    showDetailsState('Loading occupant information...', false);
    detailsModal.show();

    try {
      const query = new URLSearchParams({
        residentType,
        residentId: String(residentId),
      });

      const response = await fetch(`${detailsApiUrl}?${query.toString()}`, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
        },
      });

      if (!response.ok) {
        throw new Error('Unable to load occupant details.');
      }

      const payload = await response.json();
      const residentTypeLabel = valueOrFallback(payload.residentType, 'Resident');
      const tower = valueOrFallback(payload.tower, '-');
      const unitLabel = valueOrFallback(payload.unitLabel, '-');
      const residentName = valueOrFallback(payload.residentName, 'Unknown');

      if (detailsSub) {
        detailsSub.textContent = `${tower} / ${unitLabel} | ${residentTypeLabel} | ${residentName}`;
      }

      renderSummaryFields(payload.summaryFields);
      renderInfoSections(payload.sections);
      renderDocuments(payload.documents);
      showDetailsContent();
    } catch (error) {
      showDetailsState(error.message || 'Unable to load occupant details.', true);
      // eslint-disable-next-line no-console
      console.error(error);
    }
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
      tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-danger py-4">Unable to load past occupants. Please try again.</td></tr>';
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

  tableBody.addEventListener('click', function (event) {
    const button = event.target.closest('.pastoccupants-view-btn');

    if (!button) {
      return;
    }

    openDetails(button.dataset.residentType, button.dataset.residentId);
  });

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
