document.addEventListener('DOMContentLoaded', () => {
  const reportData = Array.isArray(window.reportData) ? [...window.reportData] : [];
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

  const searchInput = document.getElementById('report-search');
  const categorySelect = document.getElementById('report-category');
  const residentSelect = document.getElementById('report-resident');
  const statusSelect = document.getElementById('report-status');
  const tableBody = document.getElementById('reports-table-body');
  const uploadBtn = document.getElementById('uploadBtn');

  const modalEl = document.getElementById('reportsDocsModal');
  const modalLabel = document.getElementById('reportsDocsLabel');
  const modalSub = document.getElementById('reportsDocsSub');
  const docsList = document.getElementById('reportsDocsList');
  const historyList = document.getElementById('reportsHistoryList');

  const uploadModalEl = document.getElementById('uploadReportModal');
  const uploadModalLabel = document.getElementById('uploadReportLabel');
  const uploadForm = document.getElementById('uploadReportForm');
  const uploadTowerSelect = document.getElementById('uploadTowerSelect');
  const uploadUnitSelect = document.getElementById('uploadUnitSelect');
  const uploadName = document.getElementById('uploadName');
  const uploadNameOptions = document.getElementById('uploadNameOptions');
  const uploadResidentId = document.getElementById('uploadResidentId');
  const uploadRole = document.getElementById('uploadRole');
  const uploadDocs = document.getElementById('uploadDocs');
  const uploadError = document.getElementById('uploadError');
  const uploadSubmitButton = uploadForm?.querySelector('button[type="submit"]');
  const uploadSubmitDefaultHtml = uploadSubmitButton?.innerHTML || 'Upload';

  let uploadMode = { type: 'new', targetIndex: null };
  let currentDocsEntry = null;
  const reportPaginationSummary = document.getElementById('reportPaginationSummary');
  const reportPagination = document.getElementById('reportPagination');
  const pageSize = 10;
  let currentPage = 1;

  function normalizeText(value) {
    return (value || '').trim().toLowerCase();
  }

  function getQueryParam(key) {
    return new URLSearchParams(window.location.search).get(key) || '';
  }

  function findResidentFromQueryParams() {
    const residentId = getQueryParam('residentId');
    const residentType = getQueryParam('residentType');
    const residentName = getQueryParam('residentName');
    const tower = getQueryParam('tower');
    const unit = getQueryParam('unit');

    if (residentId && residentType) {
      const exact = reportData.find(
        (entry) => String(entry.residentId) === String(residentId) && entry.residentType === residentType
      );
      if (exact) {
        return exact;
      }
    }

    return reportData.find((entry) => {
      if (residentType && entry.residentType !== residentType) {
        return false;
      }

      if (tower && String(entry.towerNumber) !== tower) {
        return false;
      }

      if (unit && String(entry.unitNumber) !== unit) {
        return false;
      }

      if (residentName && normalizeText(entry.residentName) !== normalizeText(residentName)) {
        return false;
      }

      return true;
    });
  }

  function openUploadFromQuery() {
    if (getQueryParam('openUpload') !== '1') {
      return;
    }

    const resident = findResidentFromQueryParams();
    if (!resident) {
      return;
    }

    const idx = reportData.findIndex((entry) => entry.id === resident.id);
    if (idx >= 0) {
      openAddDocumentsModal(resident, idx);
    }
  }

  function formatUnitLabel(entry) {
    if (entry.towerNumber) {
      return `${entry.towerNumber} - ${entry.unitNumber}`;
    }

    return entry.unitNumber || '-';
  }

  function uniqueSortedValues(values) {
    return Array.from(new Set(values.filter((value) => value !== null && value !== undefined && value !== ''))).sort(
      (a, b) => String(a).localeCompare(String(b), undefined, { numeric: true, sensitivity: 'base' })
    );
  }

  function matchingResidents(filters = {}) {
    const tower = filters.tower ?? '';
    const unit = filters.unit ?? '';
    const residentType = filters.residentType ?? '';
    const query = normalizeText(filters.name ?? '');

    return reportData.filter((entry) => {
      if (tower && entry.towerNumber !== tower) {
        return false;
      }

      if (unit && entry.unitNumber !== unit) {
        return false;
      }

      if (residentType && entry.residentType !== residentType) {
        return false;
      }

      if (query && !normalizeText(entry.residentName).includes(query)) {
        return false;
      }

      return true;
    });
  }

  function requestUpload(formData) {
    return fetch('/api/report-documents', {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      credentials: 'same-origin',
      body: formData,
    }).then(async (response) => {
      const payload = await response.json().catch(() => null);

      if (!response.ok) {
        const message = payload && payload.message ? payload.message : 'Upload failed.';
        throw new Error(message);
      }

      return payload;
    });
  }

  async function deleteReportDocument(documentId) {
    const response = await fetch(`/api/report-documents/${documentId}`, {
      method: 'DELETE',
      headers: {
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      credentials: 'same-origin',
    });

    if (!response.ok) {
      const payload = await response.json().catch(() => null);
      const message = payload && payload.message ? payload.message : 'Unable to delete document.';
      throw new Error(message);
    }

    return response.json();
  }

  function showUploadError(message) {
    if (!uploadError) {
      return;
    }

    uploadError.innerHTML = `<div class="alert alert-danger mb-0">${message}</div>`;
  }

  function clearUploadError() {
    if (!uploadError) {
      return;
    }

    uploadError.innerHTML = '';
  }

  function setUploadSubmitLoading(isLoading) {
    if (!uploadSubmitButton) {
      return;
    }

    uploadSubmitButton.disabled = isLoading;
    uploadSubmitButton.innerHTML = isLoading
      ? '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Uploading...'
      : uploadSubmitDefaultHtml;
  }

  function populateTowerOptions() {
    if (!uploadTowerSelect) {
      return;
    }

    const towers = uniqueSortedValues(reportData.map((entry) => entry.towerNumber));
    uploadTowerSelect.innerHTML = `
      <option value="">Select tower</option>
      ${towers.map((tower) => `<option value="${tower}">${tower}</option>`).join('')}
    `;
  }

  function populateUnitOptions(selectedTower, residentType = '') {
    if (!uploadUnitSelect) {
      return;
    }

    const units = uniqueSortedValues(
      matchingResidents({ tower: selectedTower, residentType }).map((entry) => entry.unitNumber)
    );

    uploadUnitSelect.innerHTML = `
      <option value="">Select unit</option>
      ${units.map((unit) => `<option value="${unit}">${unit}</option>`).join('')}
    `;
  }

  function populateNameOptions() {
    if (!uploadNameOptions) {
      return;
    }

    const names = matchingResidents({
      tower: uploadTowerSelect?.value || '',
      unit: uploadUnitSelect?.value || '',
      residentType: uploadRole?.value || '',
    });

    uploadNameOptions.innerHTML = names
      .map((entry) => `<option value="${entry.residentName}"></option>`)
      .join('');
  }

  function setSelectedResident(entry, disableFields = false) {
    if (!entry) {
      return;
    }

    if (uploadResidentId) {
      uploadResidentId.value = entry.residentId || '';
    }

    if (uploadTowerSelect) {
      uploadTowerSelect.value = entry.towerNumber || '';
      uploadTowerSelect.disabled = disableFields;
    }

    populateUnitOptions(entry.towerNumber || '', entry.residentType || '');

    if (uploadUnitSelect) {
      uploadUnitSelect.value = entry.unitNumber || '';
      uploadUnitSelect.disabled = disableFields;
    }

    if (uploadName) {
      uploadName.value = entry.residentName || '';
      uploadName.disabled = disableFields;
    }

    if (uploadRole) {
      uploadRole.value = entry.residentType || '';
      uploadRole.disabled = disableFields;
    }

    populateNameOptions();
  }

  function clearSelectedResident() {
    if (uploadResidentId) {
      uploadResidentId.value = '';
    }
  }

  function clearResidentSelectionFields() {
    clearSelectedResident();

    if (uploadTowerSelect && !uploadTowerSelect.disabled) {
      uploadTowerSelect.value = '';
    }

    if (uploadUnitSelect && !uploadUnitSelect.disabled) {
      populateUnitOptions('');
      uploadUnitSelect.value = '';
    }

    if (uploadRole && !uploadRole.disabled) {
      uploadRole.value = '';
    }

    populateNameOptions();
  }

  function clearResidentFields() {
    clearResidentSelectionFields();

    if (uploadName && !uploadName.disabled) {
      uploadName.value = '';
    }
  }

  function resetUploadForm() {
    uploadForm?.reset();
    clearUploadError();
    clearSelectedResident();
    setUploadSubmitLoading(false);

    if (uploadTowerSelect) {
      uploadTowerSelect.disabled = false;
      uploadTowerSelect.value = '';
    }

    if (uploadUnitSelect) {
      uploadUnitSelect.disabled = false;
      uploadUnitSelect.value = '';
    }

    if (uploadName) {
      uploadName.disabled = false;
      uploadName.value = '';
    }

    if (uploadRole) {
      uploadRole.disabled = false;
      uploadRole.value = '';
    }

    populateTowerOptions();
    populateUnitOptions('');
    populateNameOptions();
  }

  function setUploadMode(mode, targetIndex = null) {
    uploadMode = { type: mode, targetIndex };

    if (uploadModalLabel) {
      uploadModalLabel.textContent = mode === 'append' ? 'Add Documents' : 'Upload Report Documents';
    }
  }

  function findResidentByCurrentFields() {
    const residentId = uploadResidentId?.value || '';
    const residentType = uploadRole?.value || '';
    const residentName = uploadName?.value || '';

    if (residentId && residentType) {
      const exactById = reportData.find(
        (entry) => String(entry.residentId) === String(residentId) && entry.residentType === residentType
      );

      if (exactById && normalizeText(exactById.residentName) === normalizeText(residentName)) {
        return exactById;
      }
    }

    const exactMatches = matchingResidents({
      tower: uploadTowerSelect?.value || '',
      unit: uploadUnitSelect?.value || '',
      residentType,
      name: residentName,
    }).filter((entry) => normalizeText(entry.residentName) === normalizeText(residentName));

    if (exactMatches.length === 1) {
      return exactMatches[0];
    }

    const globalExactMatches = reportData.filter(
      (entry) => normalizeText(entry.residentName) === normalizeText(residentName)
    );

    if (globalExactMatches.length === 1) {
      return globalExactMatches[0];
    }

    return null;
  }

  function tryAutoFillResident() {
    if (uploadMode.type === 'append') {
      return;
    }

    const resident = findResidentByCurrentFields();
    if (resident) {
      setSelectedResident(resident, false);
      return;
    }

    const matches = matchingResidents({
      tower: uploadTowerSelect?.value || '',
      unit: uploadUnitSelect?.value || '',
      residentType: uploadRole?.value || '',
    });

    if (matches.length === 1) {
      setSelectedResident(matches[0], false);
      return;
    }

    clearSelectedResident();
  }

  function renderDocs(items, target) {
    if (!target) {
      return;
    }

    if (!items || !items.length) {
      target.innerHTML = '<div class="text-muted">No documents available.</div>';
      return;
    }

    target.innerHTML = items
      .map(
        (doc) => `
          <div class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div class="fw-semibold">${doc.title}</div>
              <div class="small text-muted">${doc.category || 'General'} · ${doc.type || 'FILE'} · Uploaded ${doc.uploaded || '-'}</div>
            </div>
            <div class="d-flex gap-2">
              ${doc.downloadUrl
                ? `<a class="btn btn-sm btn-outline-primary" href="${doc.downloadUrl}" target="_blank" rel="noopener" title="View"><i class="bi bi-eye"></i></a>
                   <a class="btn btn-sm btn-outline-secondary" href="${doc.downloadUrl}" target="_blank" rel="noopener" download title="Download"><i class="bi bi-download"></i></a>`
                : ''}
              <button type="button" class="btn btn-sm btn-outline-danger delete-doc-btn" data-doc-id="${doc.id}" title="Delete document">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          </div>`
      )
      .join('');
  }

  function renderHistory(history) {
    if (!historyList) {
      return;
    }

    if (!history || !history.length) {
      historyList.innerHTML = '<div class="text-muted">No previous occupants recorded.</div>';
      return;
    }

    historyList.innerHTML = history
      .map(
        (entry) => `
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <div class="fw-semibold">${entry.residentName}</div>
              <div class="small text-muted mb-2">${entry.residentType}</div>
              <div class="list-group list-group-flush border rounded">
                ${entry.documents && entry.documents.length
                  ? entry.documents
                      .map(
                        (doc) => `
                          <div class="list-group-item">
                            <div class="fw-semibold">${doc.title}</div>
                            <div class="small text-muted">${doc.category || 'General'} · ${doc.type || 'FILE'} · Uploaded ${doc.uploaded || '-'}</div>
                          </div>`
                      )
                      .join('')
                  : '<div class="list-group-item text-muted">No documents recorded.</div>'}
              </div>
            </div>
          </div>`
      )
      .join('');
  }

  function openDocs(entry) {
    if (!entry) {
      return;
    }

    currentDocsEntry = entry;

    if (modalLabel) {
      modalLabel.textContent = entry.residentName || 'Occupant Documents';
    }

    if (modalSub) {
      modalSub.textContent = `${formatUnitLabel(entry)} · ${entry.residentType}`;
    }

    renderDocs(entry.documents || [], docsList);
    renderHistory(entry.history && entry.history.length ? entry.history : entry.isPastTenant ? [entry] : [], historyList);

    const currentTabTrigger = document.getElementById('reports-current-tab');
    const historyTabTrigger = document.getElementById('reports-history-tab');

    if (entry.isPastTenant && historyTabTrigger) {
      bootstrap.Tab.getOrCreateInstance(historyTabTrigger).show();
    } else if (currentTabTrigger) {
      bootstrap.Tab.getOrCreateInstance(currentTabTrigger).show();
    }

    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }

  function matchesFilters(entry) {
    const query = normalizeText(searchInput?.value || '');
    const category = categorySelect?.value || 'all';
    const residentType = residentSelect?.value || 'all';
    const status = statusSelect?.value || 'all';
    const haystack = `${formatUnitLabel(entry)} ${entry.residentName} ${entry.residentType}`.toLowerCase();

    return (!query || haystack.includes(query))
      && (category === 'all' || entry.category === category)
      && (residentType === 'all' || entry.residentType.toLowerCase() === residentType)
      && (status === 'all' || (status === 'active' ? !entry.isPastTenant : entry.isPastTenant));
  }

  function getStatusBadge(entry) {
    const isActive = !entry.isPastTenant;
    const status = isActive ? 'Active' : 'Inactive';
    const badgeClass = isActive ? 'text-bg-success' : 'text-bg-secondary';

    return `<span class="badge rounded-pill ${badgeClass}">${status}</span>`;
  }

  function renderRows() {
    if (!tableBody) {
      return;
    }

    const filtered = reportData.filter(matchesFilters);
    const totalItems = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));

    if (currentPage > totalPages) {
      currentPage = totalPages;
    }

    if (!filtered.length) {
      tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No reports found.</td></tr>';
      renderPagination(totalPages, totalItems);
      return;
    }

    const startIndex = (currentPage - 1) * pageSize;
    const pageEntries = filtered.slice(startIndex, startIndex + pageSize);

    tableBody.innerHTML = pageEntries
      .map((entry) => {
        const idx = reportData.findIndex((item) => item.id === entry.id);

        return `
          <tr class="align-middle">
            <td class="fw-semibold">${entry.towerNumber || '-'}</td>
            <td class="fw-semibold">${entry.unitNumber || '-'}</td>
            <td>${entry.residentName}</td>
            <td>${entry.residentType}</td>
            <td class="text-center">${getStatusBadge(entry)}</td>
            <td class="text-end align-middle">
              <div class="d-inline-flex gap-2 align-items-center justify-content-end">
                <button type="button" class="btn btn-sm btn-outline-primary view-btn" data-idx="${idx}" title="View"><i class="bi bi-eye"></i></button>
                <button type="button" class="btn btn-sm btn-outline-success add-btn" data-idx="${idx}" title="Add documents"><i class="bi bi-plus-lg"></i></button>
              </div>
            </td>
          </tr>`;
      })
      .join('');

    renderPagination(totalPages, totalItems);
  }

  function renderPagination(totalPages, totalItems) {
    if (reportPaginationSummary) {
      if (totalItems === 0) {
        reportPaginationSummary.textContent = 'Showing 0 reports';
      } else {
        const firstItem = (currentPage - 1) * pageSize + 1;
        const lastItem = Math.min(totalItems, currentPage * pageSize);
        reportPaginationSummary.textContent = `Showing ${firstItem}-${lastItem} of ${totalItems}`;
      }
    }

    if (!reportPagination) {
      return;
    }

    reportPagination.innerHTML = '';

    if (totalPages <= 1) {
      return;
    }

    const createPageButton = (label, page, isActive = false, isDisabled = false, type = 'page') => {
      const li = document.createElement('li');
      li.className = `page-item${isActive ? ' active' : ''}${isDisabled ? ' disabled' : ''}${type === 'arrow' ? ' page-arrow-item' : ''}${type === 'ellipsis' ? ' page-ellipsis-item' : ''}`;

      if (type === 'ellipsis') {
        const span = document.createElement('span');
        span.className = 'page-link';
        span.textContent = label;
        li.appendChild(span);
        return li;
      }

      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'page-link';
      button.textContent = label;
      button.disabled = isDisabled;
      button.addEventListener('click', () => {
        if (isDisabled || page === currentPage) {
          return;
        }

        currentPage = page;
        renderRows();
      });

      li.appendChild(button);
      return li;
    };

    reportPagination.appendChild(createPageButton('‹', currentPage - 1, false, currentPage === 1, 'arrow'));

    for (let page = 1; page <= totalPages; page += 1) {
      reportPagination.appendChild(createPageButton(String(page), page, page === currentPage));
    }

    reportPagination.appendChild(createPageButton('›', currentPage + 1, false, currentPage === totalPages, 'arrow'));
  }

  function openUploadModal() {
    setUploadMode('new');
    resetUploadForm();
    bootstrap.Modal.getOrCreateInstance(uploadModalEl).show();
  }

  function openAddDocumentsModal(entry, idx) {
    setUploadMode('append', idx);
    resetUploadForm();
    setSelectedResident(entry, true);
    bootstrap.Modal.getOrCreateInstance(uploadModalEl).show();
  }

  tableBody?.addEventListener('click', (event) => {
    const viewBtn = event.target.closest('.view-btn');
    if (viewBtn) {
      const idx = Number(viewBtn.dataset.idx);
      const entry = reportData[idx];
      if (entry) {
        openDocs(entry);
      }
      return;
    }

    const addBtn = event.target.closest('.add-btn');
    if (addBtn) {
      const idx = Number(addBtn.dataset.idx);
      const entry = reportData[idx];
      if (entry) {
        openAddDocumentsModal(entry, idx);
      }
    }
  });

  docsList?.addEventListener('click', async (event) => {
    const deleteBtn = event.target.closest('.delete-doc-btn');
    if (!deleteBtn) {
      return;
    }

    const documentId = deleteBtn.dataset.docId;
    if (!documentId) {
      return;
    }

    if (!confirm('Delete this document from the system and Google Drive?')) {
      return;
    }

    try {
      await deleteReportDocument(documentId);

      if (currentDocsEntry?.documents) {
        currentDocsEntry.documents = currentDocsEntry.documents.filter(
          (doc) => String(doc.id) !== String(documentId)
        );
      }

      renderDocs(currentDocsEntry?.documents || [], docsList);
    } catch (error) {
      alert(error.message || 'Unable to delete document.');
    }
  });

  const resetAndRenderRows = () => {
    currentPage = 1;
    renderRows();
  };

  searchInput?.addEventListener('input', resetAndRenderRows);
  categorySelect?.addEventListener('change', resetAndRenderRows);
  residentSelect?.addEventListener('change', resetAndRenderRows);
  statusSelect?.addEventListener('change', resetAndRenderRows);
  uploadBtn?.addEventListener('click', openUploadModal);

  uploadTowerSelect?.addEventListener('change', () => {
    if (uploadTowerSelect.disabled) {
      return;
    }

    clearSelectedResident();
    populateUnitOptions(uploadTowerSelect.value, uploadRole?.value || '');
    if (uploadUnitSelect) {
      uploadUnitSelect.value = '';
    }
    populateNameOptions();
    tryAutoFillResident();
  });

  uploadUnitSelect?.addEventListener('change', () => {
    if (uploadUnitSelect.disabled) {
      return;
    }

    clearSelectedResident();
    populateNameOptions();
    tryAutoFillResident();
  });

  uploadRole?.addEventListener('change', () => {
    if (uploadRole.disabled) {
      return;
    }

    clearSelectedResident();
    populateUnitOptions(uploadTowerSelect?.value || '', uploadRole.value);
    populateNameOptions();
    tryAutoFillResident();
  });

  uploadName?.addEventListener('input', () => {
    if (uploadName.disabled) {
      return;
    }

    clearSelectedResident();

    if (normalizeText(uploadName.value) === '') {
      clearResidentFields();
      return;
    }

    const resident = reportData.filter(
      (entry) => normalizeText(entry.residentName) === normalizeText(uploadName.value)
    );

    if (resident.length === 1) {
      setSelectedResident(resident[0], false);
      return;
    }

    clearResidentSelectionFields();
  });

  uploadForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearUploadError();
    setUploadSubmitLoading(true);

    const resident = findResidentByCurrentFields();

    if (!resident) {
      showUploadError('Please select a valid resident so the information can be filled automatically.');
      setUploadSubmitLoading(false);
      return;
    }

    const files = Array.from(uploadDocs?.files || []);
    if (!files.length) {
      showUploadError('Please upload at least one document.');
      setUploadSubmitLoading(false);
      return;
    }

    const formData = new FormData();
    formData.append('residentId', String(resident.residentId));
    formData.append('residentType', resident.residentType);
    formData.append('tower', resident.towerNumber || '');
    formData.append('unit', resident.unitNumber || '');
    formData.append('residentName', resident.residentName || '');

    files.forEach((file) => {
      formData.append('documents[]', file);
    });

    try {
      const payload = await requestUpload(formData);
      const savedDocuments = Array.isArray(payload.documents) ? payload.documents : [];
      const entryIndex = reportData.findIndex(
        (entry) => String(entry.residentId) === String(resident.residentId) && entry.residentType === resident.residentType
      );

      if (entryIndex >= 0) {
        reportData[entryIndex].documents = [...savedDocuments, ...(reportData[entryIndex].documents || [])];
      }

      renderRows();
      bootstrap.Modal.getOrCreateInstance(uploadModalEl).hide();
    } catch (error) {
      showUploadError(error.message || 'Unable to upload report documents.');
    } finally {
      setUploadSubmitLoading(false);
    }
  });

  populateTowerOptions();
  populateUnitOptions('');
  populateNameOptions();
  renderRows();
  openUploadFromQuery();
});
