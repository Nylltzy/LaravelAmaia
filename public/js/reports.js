document.addEventListener('DOMContentLoaded', () => {
  const reportData = [
    {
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

  function matchesFilters(entry) {
    const query = (searchInput?.value || '').toLowerCase().trim();
    const category = categorySelect?.value || 'all';
    const resident = residentSelect?.value || 'all';

    const haystack = `${entry.unitNumber} ${entry.residentName} ${entry.residentType}`.toLowerCase();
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
    modalSub.textContent = `Unit ${entry.unitNumber} · ${entry.residentType}`;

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
          <td class="fw-semibold">${entry.unitNumber}</td>
          <td>${entry.residentName}</td>
          <td>${entry.residentType}</td>
          <td class="text-end">
            <div class="d-inline-flex gap-2">
              <button type="button" class="btn btn-sm btn-outline-primary view-btn" data-idx="${idx}" title="View"><i class="bi bi-eye"></i></button>
              <button type="button" class="btn btn-sm btn-outline-secondary edit-btn" title="Edit"><i class="bi bi-pencil"></i></button>
              <button type="button" class="btn btn-sm btn-outline-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>
            </div>
          </td>
        </tr>`;
      })
      .join('');
  }

  tableBody?.addEventListener('click', (e) => {
    const viewBtn = e.target.closest('.view-btn');
    if (!viewBtn) return;
    const idx = Number(viewBtn.dataset.idx);
    const entry = reportData[idx];
    if (entry) openDocs(entry);
  });

  searchInput?.addEventListener('input', renderRows);
  categorySelect?.addEventListener('change', renderRows);
  residentSelect?.addEventListener('change', renderRows);

  uploadBtn?.addEventListener('click', () => {
    alert('Upload functionality coming soon.');
  });

  renderRows();
});
