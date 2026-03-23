document.addEventListener('DOMContentLoaded', () => {
  const reportData = [
    {
      towerNumber: '1',
      unitNumber: '101',
      residentName: 'Juan dela Cruz',
      residentType: 'Owner',
      category: 'ownership',
      documents: [
        { title: 'Deed of Sale', type: 'PDF', category: 'Ownership', uploaded: 'Feb 12, 2025' },
        { title: 'ID - Government', type: 'JPG', category: 'IDs', uploaded: 'Jan 30, 2025' },
      ],
      history: [
        {
          residentName: 'Ana Cruz',
          residentType: 'Owner',
          documents: [{ title: 'Previous Contract', type: 'PDF', category: 'Leases', uploaded: 'Jan 03, 2024' }],
        },
      ],
    },
    {
      towerNumber: '1',
      unitNumber: '102',
      residentName: 'Maria Santos',
      residentType: 'Tenant',
      category: 'leases',
      documents: [
        { title: 'Lease Agreement', type: 'PDF', category: 'Leases', uploaded: 'Nov 10, 2024' },
        { title: 'Move-in Checklist', type: 'PDF', category: 'Billing', uploaded: 'Nov 08, 2024' },
      ],
      history: [
        {
          residentName: 'Lopez Family',
          residentType: 'Tenant',
          documents: [{ title: 'Exit Clearance', type: 'PDF', category: 'Billing', uploaded: 'Aug 15, 2024' }],
        },
      ],
    },
    {
      towerNumber: '2',
      unitNumber: '103',
      residentName: 'Pedro Reyes',
      residentType: 'Owner',
      category: 'billing',
      documents: [
        { title: 'Real Property Tax', type: 'PDF', category: 'Billing', uploaded: 'Mar 02, 2025' },
      ],
      history: [],
    },
  ];

  const searchInput = document.getElementById('report-search');
  const categorySelect = document.getElementById('report-category');
  const residentSelect = document.getElementById('report-resident');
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
  const uploadRole = document.getElementById('uploadRole');
  const uploadDocs = document.getElementById('uploadDocs');
  const uploadError = document.getElementById('uploadError');

  let uploadMode = { type: 'new', targetIndex: null };

  function formatUnitLabel(entry) {
    if (entry.towerNumber) {
      return `tower ${entry.towerNumber} - ${entry.unitNumber}`;
    }

    return entry.unitNumber;
  }

  function formatUploadedDate(date = new Date()) {
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
  }

  function fileTypeFromName(name) {
    const parts = name.split('.');
    if (parts.length < 2) {
      return 'FILE';
    }

    const ext = parts.pop();
    return ext ? ext.toUpperCase() : 'FILE';
  }

  function buildDocumentsFromFiles(files) {
    if (!files.length) {
      return [];
    }

    const uploaded = formatUploadedDate();
    return files.map((file) => ({
      title: file.name,
      type: fileTypeFromName(file.name),
      category: 'Uploads',
      uploaded,
    }));
  }

  function uniqueSortedValues(values) {
    return Array.from(new Set(values.filter((value) => value !== null && value !== undefined && value !== ''))).sort(
      (a, b) => String(a).localeCompare(String(b), undefined, { numeric: true, sensitivity: 'base' })
    );
  }

  function populateTowerOptions() {
    if (!uploadTowerSelect) return;

    const towers = uniqueSortedValues(reportData.map((entry) => entry.towerNumber));
    uploadTowerSelect.innerHTML = `
      <option value="">Select tower</option>
      ${towers.map((tower) => `<option value="${tower}">${tower}</option>`).join('')}
    `;
  }

  function populateUnitOptions(selectedTower) {
    if (!uploadUnitSelect) return;

    const units = uniqueSortedValues(
      reportData
        .filter((entry) => !selectedTower || entry.towerNumber === selectedTower)
        .map((entry) => entry.unitNumber)
    );

    uploadUnitSelect.innerHTML = `
      <option value="">Select unit</option>
      ${units.map((unit) => `<option value="${unit}">${unit}</option>`).join('')}
    `;
  }

  function resetUploadForm() {
    if (uploadForm) {
      uploadForm.reset();
    }

    if (uploadError) {
      uploadError.innerHTML = '';
    }

    if (uploadTowerSelect) {
      uploadTowerSelect.value = '';
      uploadTowerSelect.disabled = false;
    }

    if (uploadUnitSelect) {
      uploadUnitSelect.value = '';
      uploadUnitSelect.disabled = false;
    }

    if (uploadName) {
      uploadName.value = '';
      uploadName.disabled = false;
    }

    if (uploadRole) {
      uploadRole.value = '';
      uploadRole.disabled = false;
    }
  }

  function showUploadError(message) {
    if (!uploadError) return;
    uploadError.innerHTML = `<div class="alert alert-danger mb-0">${message}</div>`;
  }

  function clearUploadError() {
    if (!uploadError) return;
    uploadError.innerHTML = '';
  }

  function setUploadMode(mode, targetIndex = null) {
    uploadMode = { type: mode, targetIndex };
    if (uploadModalLabel) {
      uploadModalLabel.textContent = mode === 'append' ? 'Add Documents' : 'Upload Report Documents';
    }
  }

  function prefillUploadForEntry(entry) {
    if (!entry) return;

    populateTowerOptions();
    populateUnitOptions(entry.towerNumber);

    if (uploadTowerSelect) {
      uploadTowerSelect.value = entry.towerNumber || '';
      uploadTowerSelect.disabled = true;
    }

    if (uploadUnitSelect) {
      uploadUnitSelect.value = entry.unitNumber || '';
      uploadUnitSelect.disabled = true;
    }

    if (uploadName) {
      uploadName.value = entry.residentName || '';
      uploadName.disabled = true;
    }

    if (uploadRole) {
      uploadRole.value = entry.residentType || '';
      uploadRole.disabled = true;
    }
  }

  function matchesFilters(entry) {
    const query = (searchInput?.value || '').toLowerCase().trim();
    const category = categorySelect?.value || 'all';
    const resident = residentSelect?.value || 'all';

    const haystack = `${formatUnitLabel(entry)} ${entry.residentName} ${entry.residentType}`.toLowerCase();
    const matchesSearch = !query || haystack.includes(query);
    const matchesCategory = category === 'all' || entry.category === category;
    const matchesResident = resident === 'all' || entry.residentType.toLowerCase() === resident;
    return matchesSearch && matchesCategory && matchesResident;
  }

  function renderDocs(items, target) {
    if (!target) return;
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
              <div class="small text-muted">${doc.category || 'General'} · ${doc.type || 'FILE'} · Uploaded ${doc.uploaded || '-'} </div>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-sm btn-outline-primary" type="button" title="View"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-secondary" type="button" title="Download"><i class="bi bi-download"></i></button>
            </div>
          </div>`
      )
      .join('');
  }

  function renderHistory(history) {
    if (!historyList) return;
    if (!history || !history.length) {
      historyList.innerHTML = '<div class="text-muted">No previous occupants recorded.</div>';
      return;
    }

    historyList.innerHTML = history
      .map(
        (entry) => `
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                  <div class="fw-semibold">${entry.residentName}</div>
                  <div class="small text-muted">${entry.residentType}</div>
                </div>
              </div>
              <div class="list-group list-group-flush border rounded">
                ${entry.documents && entry.documents.length
                  ? entry.documents
                      .map(
                        (doc) => `
                          <div class="list-group-item d-flex justify-content-between align-items-start">
                            <div>
                              <div class="fw-semibold">${doc.title}</div>
                              <div class="small text-muted">${doc.category || 'General'} · ${doc.type || 'FILE'} · Uploaded ${doc.uploaded || '-'}</div>
                            </div>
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
    modalLabel.textContent = entry.residentName || 'Occupant Documents';
    modalSub.textContent = `${formatUnitLabel(entry)} · ${entry.residentType}`;

    renderDocs(entry.documents || [], docsList);
    renderHistory(entry.history || []);

    const tabTrigger = document.getElementById('reports-current-tab');
    if (tabTrigger) {
      bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
  }

  function renderRows() {
    if (!tableBody) return;

    const filtered = reportData.filter(matchesFilters);

    if (!filtered.length) {
      tableBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">No reports found.</td></tr>';
      return;
    }

    tableBody.innerHTML = filtered
      .map((entry) => {
        const idx = reportData.indexOf(entry);
        return `
        <tr>
          <td class="fw-semibold">${formatUnitLabel(entry)}</td>
          <td>${entry.residentName}</td>
          <td>${entry.residentType}</td>
          <td class="text-end">
            <div class="d-inline-flex gap-2">
              <button type="button" class="btn btn-sm btn-outline-primary view-btn" data-idx="${idx}" title="View"><i class="bi bi-eye"></i></button>
              <button type="button" class="btn btn-sm btn-outline-success add-btn" data-idx="${idx}" title="Add documents"><i class="bi bi-plus-lg"></i></button>
              <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-idx="${idx}" title="Delete"><i class="bi bi-trash"></i></button>
            </div>
          </td>
        </tr>`;
      })
      .join('');
  }

  function openUploadModal() {
    if (!uploadModalEl) return;
    setUploadMode('new');
    populateTowerOptions();
    populateUnitOptions('');
    resetUploadForm();

    const modal = bootstrap.Modal.getOrCreateInstance(uploadModalEl);
    modal.show();
  }

  function openAddDocumentsModal(entry, idx) {
    if (!uploadModalEl) return;
    setUploadMode('append', idx);
    resetUploadForm();
    prefillUploadForEntry(entry);

    const modal = bootstrap.Modal.getOrCreateInstance(uploadModalEl);
    modal.show();
  }

  tableBody?.addEventListener('click', (e) => {
    const viewBtn = e.target.closest('.view-btn');
    if (viewBtn) {
      const idx = Number(viewBtn.dataset.idx);
      const entry = reportData[idx];
      if (entry) openDocs(entry);
      return;
    }

    const addBtn = e.target.closest('.add-btn');
    if (addBtn) {
      const idx = Number(addBtn.dataset.idx);
      const entry = reportData[idx];
      if (entry) openAddDocumentsModal(entry, idx);
    }
  });

  searchInput?.addEventListener('input', renderRows);
  categorySelect?.addEventListener('change', renderRows);
  residentSelect?.addEventListener('change', renderRows);

  uploadBtn?.addEventListener('click', openUploadModal);
  uploadTowerSelect?.addEventListener('change', () => {
    if (uploadTowerSelect?.disabled) return;
    const selectedTower = uploadTowerSelect.value;
    populateUnitOptions(selectedTower);
    if (uploadUnitSelect) {
      uploadUnitSelect.value = '';
    }
  });

  uploadForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    clearUploadError();

    const towerValue = uploadTowerSelect?.value || '';
    const unitValue = uploadUnitSelect?.value || '';
    const nameValue = uploadName?.value.trim() || '';
    const roleValue = uploadRole?.value || '';
    const files = uploadDocs ? Array.from(uploadDocs.files || []) : [];

    if (!towerValue || !unitValue || !nameValue || !roleValue) {
      showUploadError('Please complete the unit, name, and role fields.');
      return;
    }

    if (!files.length) {
      showUploadError('Please upload at least one document.');
      return;
    }

    const newDocs = buildDocumentsFromFiles(files);

    if (uploadMode.type === 'append' && uploadMode.targetIndex !== null) {
      const target = reportData[uploadMode.targetIndex];
      if (target) {
        target.documents = [...(target.documents || []), ...newDocs];
      }
    } else {
      const newEntry = {
        towerNumber: towerValue,
        unitNumber: unitValue,
        residentName: nameValue,
        residentType: roleValue,
        category: roleValue.toLowerCase() === 'owner' ? 'ownership' : 'leases',
        documents: newDocs,
        history: [],
      };

      reportData.unshift(newEntry);
    }

    renderRows();

    if (uploadModalEl) {
      bootstrap.Modal.getOrCreateInstance(uploadModalEl).hide();
    }
  });

  renderRows();
});
