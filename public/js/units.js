document.addEventListener('DOMContentLoaded', function(){
  const tbody = document.querySelector('table tbody');
  const editUnitModalEl = document.getElementById('editUnitModal');
  const editUnitModal = editUnitModalEl ? new bootstrap.Modal(editUnitModalEl) : null;
  const editUnitForm = document.getElementById('editUnitForm');
  const editUnitIndex = document.getElementById('editUnitIndex');
  const editUnitLabelText = document.getElementById('editUnitLabelText');
  const editOwnerName = document.getElementById('editOwnerName');
  const editTower = document.getElementById('editTower');
  const editUnitNo = document.getElementById('editUnitNo');
  const editStatus = document.getElementById('editStatus');
  const saveUnitEditBtn = document.getElementById('saveUnitEditBtn');
  const unitViewInfoModalEl = document.getElementById('unitViewInfoModal');
  const unitViewInfoModal = unitViewInfoModalEl ? new bootstrap.Modal(unitViewInfoModalEl) : null;
  const unitDocsModalEl = document.getElementById('unitDocsModal');
  const unitDocsModal = unitDocsModalEl ? new bootstrap.Modal(unitDocsModalEl) : null;
  const unitViewDocsBtn = document.getElementById('unitViewDocsBtn');
  const vuUnitNo = document.getElementById('vuUnitNo');
  const vuTower = document.getElementById('vuTower');
  const vuStatus = document.getElementById('vuStatus');
  const vuOwner = document.getElementById('vuOwner');
  const vuTenant = document.getElementById('vuTenant');
  const unitDocsUnitNo = document.getElementById('unitDocsUnitNo');
  const unitDocsOwner = document.getElementById('unitDocsOwner');
  const unitDocsTenant = document.getElementById('unitDocsTenant');
  const unitDocsSource = document.getElementById('unitDocsSource');
  const unitDocsContainer = document.getElementById('unitDocsContainer');
  const unitDocsToolbar = document.getElementById('unitDocsToolbar');
  const unitDocCategory = document.getElementById('unitDocCategory');
  const unitDocViewList = document.getElementById('unitDocViewList');
  const unitDocViewGrid = document.getElementById('unitDocViewGrid');
  const unitDocsUploadToggle = document.getElementById('unitDocsUploadToggle');
  const unitDocsUploadPanel = document.getElementById('unitDocsUploadPanel');
  const unitDocUploadBtn = document.getElementById('unitDocUploadBtn');
  const unitDocUploadFile = document.getElementById('unitDocUploadFile');
  const unitDocUploadCategory = document.getElementById('unitDocUploadCategory');
  const unitDocUploadDesc = document.getElementById('unitDocUploadDesc');
  const unitHistoryModalEl = document.getElementById('unitHistoryModal');
  const unitHistoryModal = unitHistoryModalEl ? new bootstrap.Modal(unitHistoryModalEl) : null;
  const unitHistoryBtn = document.getElementById('unitHistoryBtn');
  const unitHistoryUnitNo = document.getElementById('unitHistoryUnitNo');
  const unitOwnerHistoryList = document.getElementById('unitOwnerHistoryList');
  const unitTenantHistoryList = document.getElementById('unitTenantHistoryList');
  const addHistoryEntryBtn = document.getElementById('addHistoryEntryBtn');
  const addHistoryRecordModalEl = document.getElementById('addHistoryRecordModal');
  const addHistoryRecordModal = addHistoryRecordModalEl ? new bootstrap.Modal(addHistoryRecordModalEl) : null;
  const addHistoryRecordForm = document.getElementById('addHistoryRecordForm');
  const historyRole = document.getElementById('historyRole');
  const historyName = document.getElementById('historyName');
  const historyTower = document.getElementById('historyTower');
  const historyUnit = document.getElementById('historyUnit');
  const historyTenantContractFields = document.getElementById('historyTenantContractFields');
  const historyContractStart = document.getElementById('historyContractStart');
  const historyContractEnd = document.getElementById('historyContractEnd');
  const historyRecordFiles = document.getElementById('historyRecordFiles');
  const historyAttachBtn = document.getElementById('historyAttachBtn');
  const historyAttachCount = document.getElementById('historyAttachCount');
  const saveHistoryRecordBtn = document.getElementById('saveHistoryRecordBtn');
  let currentViewUnit = null;
  let currentDocEntries = [];

  function statusBadgeClass(status){
    return status === 'Occupied' ? 'text-bg-success' : status === 'Vacant' ? 'text-bg-warning' : 'text-bg-info';
  }

  function createDoc(title, category, type, size, uploaded){
    return { title, category, type, size, uploaded };
  }

  const sample = [
    {
      unitNo:'A-101', tower:'Tower A', status:'Occupied', owner:'Maria Santos', tenant:'John Cruz',
      currentDocs: [
        createDoc('Proof of Ownership.pdf', 'ownership', 'PDF', '520 KB', 'Jan 12, 2024'),
        createDoc('Lease Agreement.pdf', 'leases', 'PDF', '1.1 MB', 'Mar 03, 2023'),
        createDoc('Move-in Billing Receipt.png', 'billing', 'PNG', '410 KB', 'Jan 25, 2024'),
        createDoc('Unit Condition.jpg', 'photos', 'JPG', '2.4 MB', 'Nov 18, 2023')
      ],
      history: {
        owners: [
          {
            name: 'Juan Dela Cruz', from: '2018', to: '2021',
            docs: [
              createDoc('Previous Deed of Sale.pdf', 'ownership', 'PDF', '460 KB', 'Apr 05, 2020'),
              createDoc('Owner ID - Juan.png', 'ownership', 'PNG', '320 KB', 'Apr 10, 2020')
            ]
          }
        ],
        tenants: [
          {
            name: 'Maria Reyes', from: '2021', to: '2023',
            docs: [
              createDoc('Past Lease Contract.pdf', 'leases', 'PDF', '980 KB', 'Jun 12, 2021'),
              createDoc('Utility Billing Receipt.pdf', 'billing', 'PDF', '210 KB', 'Dec 15, 2022')
            ]
          }
        ]
      }
    },
    {
      unitNo:'B-208', tower:'Tower B', status:'Vacant', owner:'Peter Lim', tenant:'-',
      currentDocs: [
        createDoc('Title Transfer.pdf', 'ownership', 'PDF', '610 KB', 'Aug 11, 2022')
      ],
      history: { owners: [], tenants: [] }
    },
    {
      unitNo:'C-307', tower:'Tower C', status:'Maintenance', owner:'Rina Flores', tenant:'-',
      currentDocs: [
        createDoc('Maintenance Inspection.jpg', 'photos', 'JPG', '1.5 MB', 'Jan 28, 2026')
      ],
      history: { owners: [], tenants: [] }
    }
  ];

  // Render table rows with action buttons
  function renderTableRows(){
    tbody.innerHTML = '';
    sample.forEach((item, index) => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td class="ps-3">${item.unitNo}</td>
        <td>${item.tower}</td>
        <td><span class="badge ${statusBadgeClass(item.status)}">${item.status}</span></td>
        <td>${item.owner}</td>
        <td>${item.tenant}</td>
        <td class="text-end pe-3 unit-actions">
          <button class="btn btn-sm btn-outline-primary me-2 view-btn" data-idx="${index}" title="View"><i class="bi bi-eye"></i></button>
          <button class="btn btn-sm btn-outline-secondary me-2 edit-btn" data-idx="${index}" title="Edit"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-outline-danger delete-btn" data-idx="${index}" title="Delete"><i class="bi bi-trash"></i></button>
        </td>
      `;
      tbody.appendChild(row);
    });
  }

  // Initial render
  renderTableRows();

  // Handle button clicks
  tbody.addEventListener('click', function(e){
    const viewBtn = e.target.closest('.view-btn');
    const editBtn = e.target.closest('.edit-btn');
    const deleteBtn = e.target.closest('.delete-btn');

    if(viewBtn){
      const idx = viewBtn.dataset.idx;
      const unit = sample[idx];
      currentViewUnit = unit;
      if(vuUnitNo) vuUnitNo.textContent = unit.unitNo || '-';
      if(vuTower) vuTower.textContent = unit.tower || '-';
      if(vuStatus){
        vuStatus.textContent = unit.status || '-';
        vuStatus.className = `badge ${statusBadgeClass(unit.status)}`;
      }
      if(vuOwner) vuOwner.textContent = unit.owner || '-';
      if(vuTenant) vuTenant.textContent = unit.tenant || '-';
      if(unitViewInfoModal) unitViewInfoModal.show();
    } else if(editBtn){
      const idx = editBtn.dataset.idx;
      const unit = sample[idx];
      if (!editUnitModal) return;
      editUnitIndex.value = idx;
      editOwnerName.textContent = unit.owner;
      editTower.textContent = unit.tower;
      editUnitNo.textContent = unit.unitNo;
      if (editUnitLabelText) {
        editUnitLabelText.textContent = `Edit Unit Status - ${unit.unitNo}`;
      }
      editStatus.value = unit.status;
      editUnitForm.classList.remove('was-validated');
      editUnitModal.show();
    } else if(deleteBtn){
      const idx = deleteBtn.dataset.idx;
      const unit = sample[idx];
      if(confirm(`Are you sure you want to delete Unit ${unit.unitNo}?`)){
        sample.splice(idx, 1);
        renderTableRows();
      }
    }
  });

  if (saveUnitEditBtn) {
    saveUnitEditBtn.addEventListener('click', function(){
      if (editUnitForm.checkValidity() === false) {
        editUnitForm.classList.add('was-validated');
        return;
      }

      const idx = Number(editUnitIndex.value);
      if (Number.isNaN(idx) || !sample[idx]) return;

      sample[idx].status = editStatus.value;
      renderTableRows();
      editUnitModal.hide();
    });
  }

  if(unitViewDocsBtn){
    unitViewDocsBtn.addEventListener('click', function(){
      if(!currentViewUnit) return;
      if(unitDocsUnitNo) unitDocsUnitNo.textContent = currentViewUnit.unitNo || '-';
      if(unitDocsOwner) unitDocsOwner.textContent = currentViewUnit.owner || '-';
      if(unitDocsTenant) unitDocsTenant.textContent = currentViewUnit.tenant || '-';
      if(unitDocsSource) unitDocsSource.textContent = 'Current Unit Records';
      currentDocEntries = currentViewUnit.currentDocs || [];
      renderUnitDocs(currentDocEntries);
      if(unitViewInfoModal) unitViewInfoModal.hide();
      if(unitDocsModal) unitDocsModal.show();
    });
  }

  function renderHistoryList(container, items, role){
    if(!container) return;
    if(!items || !items.length){
      container.innerHTML = '<div class="text-muted small border rounded p-2 bg-light">No records available.</div>';
      return;
    }
    container.innerHTML = items.map((item, index) => `
      <div class="history-item">
        <div>
          <div class="fw-semibold">${item.name}</div>
          <div class="history-meta">${item.from || '-'} to ${item.to || '-'}</div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary history-docs-btn" data-role="${role}" data-index="${index}">View Documents</button>
      </div>
    `).join('');
  }

  if(unitHistoryBtn){
    unitHistoryBtn.addEventListener('click', function(){
      if(!currentViewUnit) return;
      if(unitHistoryUnitNo) unitHistoryUnitNo.textContent = currentViewUnit.unitNo || '-';
      renderHistoryList(unitOwnerHistoryList, currentViewUnit.history?.owners || [], 'owner');
      renderHistoryList(unitTenantHistoryList, currentViewUnit.history?.tenants || [], 'tenant');
      if(unitViewInfoModal) unitViewInfoModal.hide();
      if(unitHistoryModal) unitHistoryModal.show();
    });
  }

  function openDocsFromHistory(role, index){
    if(!currentViewUnit) return;
    const list = role === 'owner' ? (currentViewUnit.history?.owners || []) : (currentViewUnit.history?.tenants || []);
    const record = list[index];
    if(!record) return;

    if(unitDocsUnitNo) unitDocsUnitNo.textContent = currentViewUnit.unitNo || '-';
    if(role === 'owner'){
      if(unitDocsOwner) unitDocsOwner.textContent = record.name || '-';
      if(unitDocsTenant) unitDocsTenant.textContent = '-';
      if(unitDocsSource) unitDocsSource.textContent = `Previous Owner: ${record.name || '-'}`;
    } else {
      if(unitDocsOwner) unitDocsOwner.textContent = currentViewUnit.owner || '-';
      if(unitDocsTenant) unitDocsTenant.textContent = record.name || '-';
      if(unitDocsSource) unitDocsSource.textContent = `Previous Tenant: ${record.name || '-'}`;
    }

    currentDocEntries = record.docs || [];
    renderUnitDocs(currentDocEntries);
    if(unitHistoryModal) unitHistoryModal.hide();
    if(unitDocsModal) unitDocsModal.show();
  }

  if(unitOwnerHistoryList){
    unitOwnerHistoryList.addEventListener('click', function(e){
      const viewBtn = e.target.closest('.history-docs-btn');
      if(!viewBtn) return;
      openDocsFromHistory(viewBtn.dataset.role, Number(viewBtn.dataset.index));
    });
  }
  if(unitTenantHistoryList){
    unitTenantHistoryList.addEventListener('click', function(e){
      const viewBtn = e.target.closest('.history-docs-btn');
      if(!viewBtn) return;
      openDocsFromHistory(viewBtn.dataset.role, Number(viewBtn.dataset.index));
    });
  }

  if(historyRole){
    historyRole.addEventListener('change', function(){
      const isTenant = historyRole.value === 'tenant';
      if(historyTenantContractFields) historyTenantContractFields.classList.toggle('d-none', !isTenant);
      if(historyContractStart) historyContractStart.required = isTenant;
      if(historyContractEnd) historyContractEnd.required = isTenant;
    });
  }

  if(historyAttachBtn && historyRecordFiles){
    historyAttachBtn.addEventListener('click', function(){
      historyRecordFiles.click();
    });
  }
  if(historyRecordFiles){
    historyRecordFiles.addEventListener('change', function(){
      const count = historyRecordFiles.files ? historyRecordFiles.files.length : 0;
      if(historyAttachCount) historyAttachCount.textContent = count ? `${count} file(s) selected.` : 'No files selected.';
    });
  }

  if(addHistoryEntryBtn){
    addHistoryEntryBtn.addEventListener('click', function(){
      if(!currentViewUnit || !addHistoryRecordModal) return;
      if(addHistoryRecordForm) addHistoryRecordForm.reset();
      if(historyRole) historyRole.value = '';
      if(historyTower) historyTower.value = currentViewUnit.tower || '';
      if(historyUnit) historyUnit.value = currentViewUnit.unitNo || '';
      if(historyTenantContractFields) historyTenantContractFields.classList.add('d-none');
      if(historyContractStart) historyContractStart.required = false;
      if(historyContractEnd) historyContractEnd.required = false;
      if(historyAttachCount) historyAttachCount.textContent = 'No files selected.';
      addHistoryRecordModal.show();
    });
  }

  function inferCategoryFromFile(fileName, role){
    const lower = (fileName || '').toLowerCase();
    if(lower.endsWith('.jpg') || lower.endsWith('.jpeg') || lower.endsWith('.png')) return 'photos';
    if(lower.includes('receipt') || lower.includes('billing')) return 'billing';
    if(lower.includes('lease') || lower.includes('contract')) return 'leases';
    return role === 'tenant' ? 'leases' : 'ownership';
  }

  if(saveHistoryRecordBtn){
    saveHistoryRecordBtn.addEventListener('click', function(){
      if(!currentViewUnit) return;
      if(!historyRole || !historyName) return;
      const role = historyRole.value;
      const name = (historyName.value || '').trim();
      if(historyRole) historyRole.classList.toggle('is-invalid', !role);
      if(historyName) historyName.classList.toggle('is-invalid', !name);
      if(!role || !name) return;
      if(role === 'tenant'){
        const missingDates = !historyContractStart?.value || !historyContractEnd?.value;
        const badOrder = !!historyContractStart?.value && !!historyContractEnd?.value && historyContractEnd.value < historyContractStart.value;
        if(historyContractStart) historyContractStart.classList.toggle('is-invalid', missingDates || badOrder);
        if(historyContractEnd) historyContractEnd.classList.toggle('is-invalid', missingDates || badOrder);
        if(missingDates || badOrder) return;
      }

      const files = historyRecordFiles?.files ? Array.from(historyRecordFiles.files) : [];
      const docs = files.map(file => {
        const ext = file.name.includes('.') ? file.name.split('.').pop().toUpperCase() : 'FILE';
        return createDoc(
          file.name,
          inferCategoryFromFile(file.name, role),
          ext,
          '-',
          new Date().toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' })
        );
      });

      const historyList = role === 'owner' ? currentViewUnit.history.owners : currentViewUnit.history.tenants;
      historyList.push({
        name,
        from: role === 'tenant' ? historyContractStart.value : '-',
        to: role === 'tenant' ? historyContractEnd.value : '-',
        docs
      });

      renderHistoryList(unitOwnerHistoryList, currentViewUnit.history?.owners || [], 'owner');
      renderHistoryList(unitTenantHistoryList, currentViewUnit.history?.tenants || [], 'tenant');
      if(addHistoryRecordModal) addHistoryRecordModal.hide();
    });
  }

  function getDocIcon(category, type){
    if(type === 'photo' || category === 'photos') return 'bi-image';
    if(category === 'billing') return 'bi-receipt';
    if(category === 'leases') return 'bi-file-earmark-pdf';
    return 'bi-file-earmark-text';
  }

  function renderUnitDocs(entries){
    if(!unitDocsContainer) return;
    if(!entries || !entries.length){
      unitDocsContainer.innerHTML = '<div class="text-muted border rounded p-3 bg-light">No documents available for this record.</div>';
      return;
    }
    unitDocsContainer.innerHTML = entries.map((doc) => {
      const category = doc.category || 'ownership';
      const type = (doc.type || '').toLowerCase() === 'jpg' || (doc.type || '').toLowerCase() === 'png' ? 'photo' : 'file';
      const thumbClass = type === 'photo'
        ? 'bg-info-subtle text-info-emphasis'
        : category === 'billing'
          ? 'bg-warning-subtle text-warning-emphasis'
          : 'bg-primary-subtle text-primary';
      return `
        <div class="doc-card list-group-item" data-category="${category}" data-type="${type}">
          <div class="doc-thumb ${thumbClass}"><i class="bi ${getDocIcon(category, type)}"></i></div>
          <div class="doc-info">
            <div class="doc-title">${doc.title || 'Untitled Document'}</div>
            <div class="doc-meta">${doc.type || 'FILE'} • ${doc.size || '-'} • Uploaded ${doc.uploaded || '-'}</div>
            <span class="badge text-bg-light border">${(category || 'general').charAt(0).toUpperCase() + (category || 'general').slice(1)}</span>
          </div>
          <div class="doc-actions">
            <button class="btn btn-sm btn-secondary me-2" title="Open"><i class="bi bi-eye"></i></button>
            <button class="btn btn-sm btn-primary me-2" title="Download"><i class="bi bi-download"></i></button>
            <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
          </div>
        </div>
      `;
    }).join('');
  }

  function applyUnitDocFilters(){
    if(!unitDocsContainer || !unitDocCategory) return;
    const category = unitDocCategory.value;
    unitDocsContainer.querySelectorAll('.doc-card').forEach(card => {
      const match = category === 'all' || card.dataset.category === category;
      card.classList.toggle('d-none', !match);
    });
  }

  function setUnitDocView(view){
    if(!unitDocsContainer) return;
    unitDocsContainer.classList.toggle('view-grid', view === 'grid');
    unitDocsContainer.classList.toggle('view-list', view === 'list');
  }

  if(unitDocCategory) unitDocCategory.addEventListener('change', applyUnitDocFilters);
  if(unitDocViewList) unitDocViewList.addEventListener('change', () => setUnitDocView('list'));
  if(unitDocViewGrid) unitDocViewGrid.addEventListener('change', () => setUnitDocView('grid'));

  if(unitDocsUploadToggle && unitDocsUploadPanel){
    unitDocsUploadToggle.addEventListener('click', function(){
      unitDocsUploadPanel.classList.toggle('d-none');
      if(unitDocsToolbar) unitDocsToolbar.classList.toggle('d-none');
      if(unitDocsContainer) unitDocsContainer.classList.toggle('d-none');
    });
  }

  if(unitDocsModalEl){
    unitDocsModalEl.addEventListener('shown.bs.modal', function(){
      if(unitDocsUploadPanel) unitDocsUploadPanel.classList.add('d-none');
      if(unitDocsToolbar) unitDocsToolbar.classList.remove('d-none');
      if(unitDocsContainer) unitDocsContainer.classList.remove('d-none');
      if(unitDocViewList) unitDocViewList.checked = true;
      setUnitDocView('list');
      renderUnitDocs(currentDocEntries);
      applyUnitDocFilters();
    });
  }

  if(unitDocUploadBtn){
    unitDocUploadBtn.addEventListener('click', function(){
      const hasFile = !!(unitDocUploadFile && unitDocUploadFile.files && unitDocUploadFile.files[0]);
      const hasCategory = !!(unitDocUploadCategory && unitDocUploadCategory.value.trim());
      if(unitDocUploadFile) unitDocUploadFile.classList.toggle('is-invalid', !hasFile);
      if(unitDocUploadCategory) unitDocUploadCategory.classList.toggle('is-invalid', !hasCategory);
      if(!hasFile || !hasCategory) return;

      const categoryRaw = (unitDocUploadCategory?.value || '').trim();
      const category = categoryRaw ? categoryRaw.toLowerCase() : 'ownership';
      const fileName = (unitDocUploadFile && unitDocUploadFile.files && unitDocUploadFile.files[0]) ? unitDocUploadFile.files[0].name : 'Historical Document';
      const ext = fileName.includes('.') ? fileName.split('.').pop().toUpperCase() : 'FILE';
      const desc = (unitDocUploadDesc?.value || '').trim();

      const newDoc = createDoc(
        fileName + (desc ? ` - ${desc}` : ''),
        category,
        ext,
        '-',
        new Date().toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' })
      );
      currentDocEntries.push(newDoc);
      renderUnitDocs(currentDocEntries);
      applyUnitDocFilters();

      if(unitDocUploadPanel) unitDocUploadPanel.classList.add('d-none');
      if(unitDocsToolbar) unitDocsToolbar.classList.remove('d-none');
      if(unitDocsContainer) unitDocsContainer.classList.remove('d-none');

      if(unitDocUploadFile) unitDocUploadFile.value = '';
      if(unitDocUploadCategory) unitDocUploadCategory.value = '';
      if(unitDocUploadDesc) unitDocUploadDesc.value = '';
    });
  }
  // Handle Add Unit form submission
  const addUnitForm = document.getElementById('addUnitForm');
  const submitAddUnitBtn = document.getElementById('submitAddUnitBtn');

  if (submitAddUnitBtn && addUnitForm) {
    submitAddUnitBtn.addEventListener('click', function(event) {
      if (addUnitForm.checkValidity() === false) {
        event.preventDefault();
        event.stopPropagation();
        addUnitForm.classList.add('was-validated');
      } else {
        const tower = document.getElementById('addTower').value;
        const unit = document.getElementById('addUnit').value;
        const availability = document.getElementById('addAvailability').value;

        alert(`Unit added successfully!\n\nTower: ${tower}\nUnit: ${unit}\nStatus: ${availability}`);

        addUnitForm.classList.remove('was-validated');
        addUnitForm.reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('addUnitModal'));
        if (modal) {
          modal.hide();
        }
      }
    });
  }
});
