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

  const unitRecords = [];

  // Render table rows with action buttons
  function renderTableRows(){
    tbody.innerHTML = '';
    if(!unitRecords.length){
      const emptyRow = document.createElement('tr');
      emptyRow.innerHTML = `
        <td colspan="6" class="text-center text-muted py-4">No units found.</td>
      `;
      tbody.appendChild(emptyRow);
      return;
    }
    unitRecords.forEach((item, index) => {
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
      const unit = unitRecords[idx];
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
      const unit = unitRecords[idx];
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
      const unit = unitRecords[idx];
      if(confirm(`Are you sure you want to delete Unit ${unit.unitNo}?`)){
        unitRecords.splice(idx, 1);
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
      if (Number.isNaN(idx) || !unitRecords[idx]) return;

      unitRecords[idx].status = editStatus.value;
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

  // Handle Add Unit form submission (multi-step when occupied)
  const addUnitForm = document.getElementById('addUnitForm');
  const submitAddUnitBtn = document.getElementById('submitAddUnitBtn');
  const addAvailability = document.getElementById('addAvailability');

  const occupiedByModalElement = document.getElementById('occupiedByModal');
  const occupiedByModal = occupiedByModalElement ? new bootstrap.Modal(occupiedByModalElement) : null;

  const addUnitModalElement = document.getElementById('addUnitModal');
  const addUnitModal = addUnitModalElement
    ? bootstrap.Modal.getInstance(addUnitModalElement) ?? new bootstrap.Modal(addUnitModalElement)
    : null;

  const occupantInfoModalElement = document.getElementById('occupantInfoModal');
  const occupantInfoModalDialog = document.getElementById('occupantInfoModalDialog');
  const occupantOwnerTemplate = document.getElementById('occupantOwnerTemplate');
  const occupantTenantTemplate = document.getElementById('occupantTenantTemplate');
  const occupantInfoModal = occupantInfoModalElement ? new bootstrap.Modal(occupantInfoModalElement) : null;

  let shouldRestoreAddUnitModal = false;
  let pendingAddUnitData = null;
  let pendingOccupantRoles = [];
  let advanceToNextOccupantRole = false;

  const updateAddUnitCta = function () {
    if (! submitAddUnitBtn || ! addAvailability) {
      return;
    }

    const isOccupied = addAvailability.value === 'Occupied';

    submitAddUnitBtn.innerHTML = isOccupied
      ? '<i class="bi bi-arrow-right-circle me-2"></i>Next Step'
      : '<i class="bi bi-plus-circle me-2"></i>Add Unit';

    if (! isOccupied) {
      pendingAddUnitData = null;
      pendingOccupantRoles = [];
      advanceToNextOccupantRole = false;
    }
  };

  const setOccupantRole = function (role) {
    advanceToNextOccupantRole = false;

    if (role === 'OwnerTenant') {
      pendingOccupantRoles = ['Owner', 'Tenant'];
    } else {
      pendingOccupantRoles = [role];
    }

    if (occupiedByModal) {
      occupiedByModal.hide();
    }
  };

  const openOccupiedByModal = function () {
    if (! occupiedByModal) {
      return;
    }

    if (addUnitModal && addUnitModalElement && addUnitModalElement.classList.contains('show')) {
      shouldRestoreAddUnitModal = true;
      addUnitModalElement.addEventListener('hidden.bs.modal', function () {
        occupiedByModal.show();
      }, { once: true });
      addUnitModal.hide();
      return;
    }

    occupiedByModal.show();
  };

  const getTrimmedValue = function (root, selector) {
    const el = root.querySelector(selector);
    return el ? (el.value || '').trim() : '';
  };

  const buildOccupantName = function (modalEl, role) {
    if (role === 'Owner') {
      return [
        getTrimmedValue(modalEl, '#owTitle'),
        getTrimmedValue(modalEl, '#owFirst'),
        getTrimmedValue(modalEl, '#owMiddle'),
        getTrimmedValue(modalEl, '#owLast'),
      ].filter(Boolean).join(' ');
    }

    return [
      getTrimmedValue(modalEl, '#teTitle'),
      getTrimmedValue(modalEl, '#teFirst'),
      getTrimmedValue(modalEl, '#teMiddle'),
      getTrimmedValue(modalEl, '#teLast'),
    ].filter(Boolean).join(' ');
  };

  const createOccupantValidator = function (modalEl, role, getCurrentPage) {
    const isOwner = role === 'Owner';

    const ids = {
      birth: isOwner ? 'owBirth' : 'teBirth',
      contractStart: isOwner ? null : 'teContractStart',
      contractEnd: isOwner ? null : 'teContractEnd',
      tin: isOwner ? 'owTIN' : 'teTIN',
      acr: isOwner ? 'owACR' : 'teACR',
      mobile: isOwner ? 'owMobile' : 'teMobile',
      home: isOwner ? 'owHome' : 'teHome',
      work: isOwner ? 'owWork' : 'teWork',
      emailPersonal: isOwner ? 'owEmailPersonal' : 'teEmailPersonal',
      emailWork: isOwner ? 'owEmailWork' : 'teEmailWork',

      spouseLast: isOwner ? 'owSpLast' : 'teSpouseLast',
      spouseFirst: isOwner ? 'owSpFirst' : 'teSpouseFirst',
      spouseMobile: isOwner ? 'owSpMobile' : 'teSpouseMobile',
      spouseBirth: isOwner ? 'owSpBirth' : 'teSpouseBirth',
      spouseTin: isOwner ? 'owSpTIN' : 'teSpouseTIN',
      spouseHome: isOwner ? 'owSpHome' : 'teSpouseHome',
      spouseWork: isOwner ? 'owSpWork' : 'teSpouseWork',
      spouseEmailPersonal: isOwner ? 'owSpEmailPersonal' : 'teSpouseEmailPersonal',
      spouseEmailWork: isOwner ? 'owSpEmailWork' : 'teSpouseEmailWork',
    };

    const phoneIds = isOwner
      ? ['owMobile', 'owHome', 'owWork', 'owSpMobile', 'owSpHome', 'owSpWork']
      : ['teMobile', 'teHome', 'teWork', 'teSpouseMobile', 'teSpouseHome', 'teSpouseWork'];

    const idFormatIds = isOwner
      ? ['owTIN', 'owACR', 'owSpTIN']
      : ['teTIN', 'teACR', 'teSpouseTIN'];

    const spouseRequiredWhenUsed = [ids.spouseLast, ids.spouseFirst, ids.spouseMobile];

    const isValidEmail = function (value) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    };

    const isValidTin = function (value) {
      return /^\d{3}-\d{3}-\d{3}-\d{3}$/.test((value || '').trim());
    };

    const formatId12 = function (value) {
      const digits = (value || '').replace(/\D/g, '').slice(0, 12);
      const parts = digits.match(/.{1,3}/g) || [];
      return parts.join('-');
    };

    const isValidPhone = function (value) {
      const clean = (value || '').replace(/\D/g, '');
      return /^09\d{9}$/.test(clean);
    };

    const bindPhoneSanitizers = function () {
      phoneIds.forEach(function (id) {
        const input = modalEl.querySelector('#' + id);
        if (! input || input.dataset.phoneSanitized === '1') {
          return;
        }

        input.addEventListener('input', function () {
          const digits = (this.value || '').replace(/\D/g, '').slice(0, 11);
          if (this.value !== digits) {
            this.value = digits;
          }
        });

        input.setAttribute('maxlength', '11');
        input.setAttribute('minlength', '11');
        input.setAttribute('inputmode', 'numeric');
        input.setAttribute('pattern', '09\\d{9}');
        input.dataset.phoneSanitized = '1';
      });
    };

    const setInvalid = function (input, invalid, message) {
      if (! input) {
        return;
      }

      input.classList.toggle('is-invalid', !!invalid);

      const next = input.nextElementSibling;
      if (next && next.classList.contains('invalid-feedback') && ! next.classList.contains('field-error')) {
        if (invalid && message) {
          next.textContent = message;
        }
        return;
      }

      let feedback = null;
      if (next && next.classList.contains('field-error')) {
        feedback = next;
      }

      if (invalid) {
        if (! feedback) {
          feedback = document.createElement('div');
          feedback.className = 'invalid-feedback d-block field-error';
          input.insertAdjacentElement('afterend', feedback);
        }
        feedback.textContent = message || 'Invalid input.';
        return;
      }

      if (feedback) {
        feedback.remove();
      }
    };

    const validatePage1 = function (isSubmit) {
      let isValid = true;
      const page1 = modalEl.querySelector('.edit-page[data-page="1"]');
      if (! page1) {
        return true;
      }

      const inputs = page1.querySelectorAll('input[required], select[required], textarea[required]');
      inputs.forEach(function (input) {
        const shouldCheckRequired = !!isSubmit || input.dataset.touched === '1';
        const empty = (input.value || '').trim() === '';
        const invalid = shouldCheckRequired && empty;
        setInvalid(input, invalid, 'This field is required.');
        if (invalid) {
          isValid = false;
        }
      });

      const birth = page1.querySelector('#' + ids.birth);
      if (birth && birth.value) {
        const today = new Date().toISOString().split('T')[0];
        const badBirth = birth.value > today;
        setInvalid(birth, badBirth, 'Birthdate cannot be in the future.');
        if (badBirth) {
          isValid = false;
        }
      }

      if (ids.contractStart && ids.contractEnd) {
        const contractStart = page1.querySelector('#' + ids.contractStart);
        const contractEnd = page1.querySelector('#' + ids.contractEnd);
        if (contractStart && contractEnd && contractStart.value && contractEnd.value) {
          const badRange = contractEnd.value < contractStart.value;
          setInvalid(contractStart, badRange, 'Contract end must be on or after contract start.');
          setInvalid(contractEnd, badRange, 'Contract end must be on or after contract start.');
          if (badRange) {
            isValid = false;
          }
        }
      }

      const tin = page1.querySelector('#' + ids.tin);
      if (tin) {
        const badTin = tin.value.trim() !== '' && ! isValidTin(tin.value);
        setInvalid(tin, badTin, isOwner ? 'TIN must be 12 digits.' : 'TIN must be 12 digits in XXX-XXX-XXX-XXX format.');
        if (badTin) {
          isValid = false;
        }
      }

      const acr = page1.querySelector('#' + ids.acr);
      if (acr) {
        const badAcr = acr.value.trim() !== '' && ! isValidTin(acr.value);
        setInvalid(acr, badAcr, isOwner ? 'ACR must be 12 digits.' : 'ACR must be 12 digits in XXX-XXX-XXX-XXX format.');
        if (badAcr) {
          isValid = false;
        }
      }

      const mobile = page1.querySelector('#' + ids.mobile);
      if (mobile) {
        const badMobile = mobile.value.trim() !== '' && ! isValidPhone(mobile.value);
        setInvalid(mobile, badMobile, 'Mobile must be in 09XXXXXXXXX format.');
        if (badMobile) {
          isValid = false;
        }
      }

      const home = page1.querySelector('#' + ids.home);
      if (home) {
        const badHome = home.value.trim() !== '' && ! isValidPhone(home.value);
        setInvalid(home, badHome, 'Phone must be in 09XXXXXXXXX format.');
        if (badHome) {
          isValid = false;
        }
      }

      const work = page1.querySelector('#' + ids.work);
      if (work) {
        const badWork = work.value.trim() !== '' && ! isValidPhone(work.value);
        setInvalid(work, badWork, 'Phone must be in 09XXXXXXXXX format.');
        if (badWork) {
          isValid = false;
        }
      }

      const emailPersonal = page1.querySelector('#' + ids.emailPersonal);
      if (emailPersonal) {
        const badEmail = emailPersonal.value.trim() !== '' && ! isValidEmail(emailPersonal.value.trim());
        setInvalid(emailPersonal, badEmail, 'Enter a valid email address.');
        if (badEmail) {
          isValid = false;
        }
      }

      const emailWork = page1.querySelector('#' + ids.emailWork);
      if (emailWork) {
        const badEmail = emailWork.value.trim() !== '' && ! isValidEmail(emailWork.value.trim());
        setInvalid(emailWork, badEmail, 'Enter a valid email address.');
        if (badEmail) {
          isValid = false;
        }
      }

      return isValid;
    };

    const validatePage2 = function (isSubmit) {
      let isValid = true;
      const page2 = modalEl.querySelector('.edit-page[data-page="2"]');
      if (! page2) {
        return true;
      }

      const spouseFields = Array.from(page2.querySelectorAll('input, select, textarea'));
      const hasAnySpouseData = spouseFields.some(function (input) { return (input.value || '').trim() !== ''; });

      spouseRequiredWhenUsed.forEach(function (id) {
        const input = page2.querySelector('#' + id);
        if (! input) {
          return;
        }

        const shouldCheckRequired = !!isSubmit || input.dataset.touched === '1' || hasAnySpouseData;
        const missing = shouldCheckRequired && hasAnySpouseData && input.value.trim() === '';
        setInvalid(input, missing, 'This field is required when spouse data is provided.');
        if (missing) {
          isValid = false;
        }
      });

      const spBirth = page2.querySelector('#' + ids.spouseBirth);
      if (spBirth && spBirth.value) {
        const today = new Date().toISOString().split('T')[0];
        const badBirth = spBirth.value > today;
        setInvalid(spBirth, badBirth, 'Birthdate cannot be in the future.');
        if (badBirth) {
          isValid = false;
        }
      }

      const spTIN = page2.querySelector('#' + ids.spouseTin);
      if (spTIN) {
        const badTin = spTIN.value.trim() !== '' && ! isValidTin(spTIN.value);
        setInvalid(spTIN, badTin, 'TIN must be 12 digits in XXX-XXX-XXX-XXX format.');
        if (badTin) {
          isValid = false;
        }
      }

      const spMobile = page2.querySelector('#' + ids.spouseMobile);
      if (spMobile) {
        const badPhone = spMobile.value.trim() !== '' && ! isValidPhone(spMobile.value);
        setInvalid(spMobile, badPhone, 'Mobile must be in 09XXXXXXXXX format.');
        if (badPhone) {
          isValid = false;
        }
      }

      const spHome = page2.querySelector('#' + ids.spouseHome);
      if (spHome) {
        const badPhone = spHome.value.trim() !== '' && ! isValidPhone(spHome.value);
        setInvalid(spHome, badPhone, 'Phone must be in 09XXXXXXXXX format.');
        if (badPhone) {
          isValid = false;
        }
      }

      const spWork = page2.querySelector('#' + ids.spouseWork);
      if (spWork) {
        const badPhone = spWork.value.trim() !== '' && ! isValidPhone(spWork.value);
        setInvalid(spWork, badPhone, 'Phone must be in 09XXXXXXXXX format.');
        if (badPhone) {
          isValid = false;
        }
      }

      const spEmailPersonal = page2.querySelector('#' + ids.spouseEmailPersonal);
      if (spEmailPersonal) {
        const badEmail = spEmailPersonal.value.trim() !== '' && ! isValidEmail(spEmailPersonal.value.trim());
        setInvalid(spEmailPersonal, badEmail, 'Enter a valid email address.');
        if (badEmail) {
          isValid = false;
        }
      }

      const spEmailWork = page2.querySelector('#' + ids.spouseEmailWork);
      if (spEmailWork) {
        const badEmail = spEmailWork.value.trim() !== '' && ! isValidEmail(spEmailWork.value.trim());
        setInvalid(spEmailWork, badEmail, 'Enter a valid email address.');
        if (badEmail) {
          isValid = false;
        }
      }

      return isValid;
    };

    const validateAllRequired = function () {
      let isValid = true;
      const inputs = modalEl.querySelectorAll('input[required], select[required], textarea[required]');
      inputs.forEach(function (input) {
        if ((input.value || '').trim() === '') {
          setInvalid(input, true, 'This field is required.');
          isValid = false;
        } else {
          setInvalid(input, false);
        }
      });
      return isValid && validatePage1(true) && validatePage2(true);
    };

    const clearValidation = function () {
      bindPhoneSanitizers();

      const inputs = modalEl.querySelectorAll('.edit-page[data-page="1"] input, .edit-page[data-page="2"] input, input[required], select[required], textarea[required]');
      inputs.forEach(function (input) {
        input.classList.remove('is-invalid');
        input.dataset.touched = '0';

        const next = input.nextElementSibling;
        if (next && next.classList.contains('field-error')) {
          next.remove();
        }

        if (input.dataset.validationBound === '1') {
          return;
        }

        input.addEventListener('input', function () {
          if ((this.value || '').trim() !== '') {
            this.dataset.touched = '1';
          }

          const page = getCurrentPage ? getCurrentPage() : 1;
          if (page === 1) {
            validatePage1(false);
            return;
          }
          if (page === 2) {
            validatePage2(false);
            return;
          }

          if (this.value.trim() !== '') {
            this.classList.remove('is-invalid');
          }
        });

        input.addEventListener('blur', function () {
          this.dataset.touched = '1';
          const page = getCurrentPage ? getCurrentPage() : 1;
          if (page === 1) {
            validatePage1(false);
          }
          if (page === 2) {
            validatePage2(false);
          }
        });

        input.dataset.validationBound = '1';
      });

      idFormatIds.forEach(function (id) {
        const input = modalEl.querySelector('#' + id);
        if (! input || input.dataset.idFormatBound === '1') {
          return;
        }

        input.addEventListener('input', function () {
          const formatted = formatId12(this.value);
          if (this.value !== formatted) {
            this.value = formatted;
          }
          this.dataset.touched = '1';

          const page = getCurrentPage ? getCurrentPage() : 1;
          if (page === 1) {
            validatePage1(false);
          }
          if (page === 2) {
            validatePage2(false);
          }
        });

        input.dataset.idFormatBound = '1';
      });
    };

    return { validatePage1, validatePage2, validateAllRequired, clearValidation };
  };

  const initOccupantEditPager = function (modalEl, role, onSave) {
    const pages = Array.from(modalEl.querySelectorAll('.edit-page'));
    if (pages.length === 0) {
      return;
    }

    const backBtn = modalEl.querySelector('#backEditBtn');
    const nextBtn = modalEl.querySelector('#submitEditBtn');
    const pageNums = Array.from(modalEl.querySelectorAll('.page-num'));
    let currentPage = 1;

    const showPage = function (page) {
      currentPage = page;
      pages.forEach(function (el) { el.classList.add('d-none'); });
      const currentEl = modalEl.querySelector('.edit-page[data-page="' + page + '"]');
      if (currentEl) { currentEl.classList.remove('d-none'); }
      pageNums.forEach(function (btn) {
        btn.classList.toggle('active', btn.getAttribute('data-page') === String(page));
      });
      if (backBtn) { backBtn.classList.toggle('d-none', page === 1); }
      if (nextBtn) { nextBtn.textContent = page === pages.length ? 'SUBMIT' : 'NEXT'; }
    };

    const validator = createOccupantValidator(modalEl, role, function () { return currentPage; });
    validator.clearValidation();

    if (backBtn) {
      backBtn.addEventListener('click', function () {
        if (currentPage > 1) { showPage(currentPage - 1); }
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        if (currentPage === 1) {
          if (! validator.validatePage1(true)) {
            const firstInvalid = modalEl.querySelector('.edit-page[data-page="1"] .is-invalid');
            if (firstInvalid) { try { firstInvalid.focus(); } catch (e) { } }
            return;
          }
          showPage(2);
          return;
        }

        if (currentPage === 2) {
          if (! validator.validatePage2(true)) {
            const firstInvalid = modalEl.querySelector('.edit-page[data-page="2"] .is-invalid');
            if (firstInvalid) { try { firstInvalid.focus(); } catch (e) { } }
            return;
          }
          showPage(3);
          return;
        }

        if (! validator.validateAllRequired()) {
          const firstInvalid = modalEl.querySelector('.is-invalid');
          if (firstInvalid) {
            const pageEl = firstInvalid.closest('.edit-page');
            const pageAttr = pageEl ? parseInt(pageEl.getAttribute('data-page') || '1', 10) : 1;
            if (! Number.isNaN(pageAttr)) { showPage(pageAttr); }
            try { firstInvalid.focus(); } catch (e) { }
          }
          return;
        }

        if (typeof onSave === 'function') {
          onSave();
        }

        if (occupantInfoModal) { occupantInfoModal.hide(); }
      });
    }

    showPage(1);
  };
  const openOccupantInfoModal = function (role) {
    if (! occupantInfoModal || ! occupantInfoModalElement || ! occupantInfoModalDialog) {
      return;
    }

    const template = role === 'Owner' ? occupantOwnerTemplate : occupantTenantTemplate;
    if (! template) {
      return;
    }

    occupantInfoModalDialog.innerHTML = template.innerHTML;

    const label = occupantInfoModalElement.querySelector('#editInfoLabel');
    if (label) { label.textContent = role === 'Owner' ? 'Add Owner Information' : 'Add Tenant Information'; }

    const towerValue = document.getElementById('addTower') ? document.getElementById('addTower').value : '';
    const unitValue = document.getElementById('addUnit') ? document.getElementById('addUnit').value : '';
    const towerInput = occupantInfoModalElement.querySelector(role === 'Owner' ? '#owTower' : '#teTower');
    const unitInput = occupantInfoModalElement.querySelector(role === 'Owner' ? '#owUnit' : '#teUnit');
    if (towerInput) { towerInput.value = towerValue; }
    if (unitInput) { unitInput.value = unitValue; }

    initOccupantEditPager(occupantInfoModalElement, role, function () {
      if (! pendingAddUnitData) {
        return;
      }

      const occupantName = buildOccupantName(occupantInfoModalElement, role) || '-';

      if (role === 'Owner') {
        pendingAddUnitData.ownerName = occupantName;
      } else if (role === 'Tenant') {
        pendingAddUnitData.tenantName = occupantName;
      }

      if (pendingOccupantRoles.length > 0) {
        advanceToNextOccupantRole = true;
        return;
      }

      const record = {
        unitNo: pendingAddUnitData.unitNo,
        tower: pendingAddUnitData.tower,
        status: pendingAddUnitData.status,
        owner: pendingAddUnitData.ownerName || '-',
        tenant: pendingAddUnitData.tenantName || '-',
      };

      unitRecords.push(record);
      renderTableRows();

      shouldRestoreAddUnitModal = false;
      pendingAddUnitData = null;
      pendingOccupantRoles = [];
      advanceToNextOccupantRole = false;

      if (addUnitForm) {
        addUnitForm.classList.remove('was-validated');
        addUnitForm.reset();
      }

      updateAddUnitCta();

      const occupiedByLabel = record.owner !== '-' && record.tenant !== '-' ? 'Owner & Tenant' : record.owner !== '-' ? 'Owner' : 'Tenant';

      alert(
        `Unit added successfully!\n\nTower: ${record.tower}\nUnit: ${record.unitNo}\nStatus: ${record.status}`
        + `\nOccupied By: ${occupiedByLabel}`
        + (record.owner !== '-' ? `\nOwner: ${record.owner}` : '')
        + (record.tenant !== '-' ? `\nTenant: ${record.tenant}` : '')
      );
    });

    occupantInfoModal.show();
  };

  if (addAvailability) {
    addAvailability.addEventListener('change', function () {
      updateAddUnitCta();
    });
  }

  updateAddUnitCta();

  if (occupiedByModalElement) {
    occupiedByModalElement.addEventListener('hidden.bs.modal', function () {
      if (pendingOccupantRoles.length > 0) {
        const role = pendingOccupantRoles.shift();
        openOccupantInfoModal(role);
        return;
      }

      if (shouldRestoreAddUnitModal && addUnitModal) {
        shouldRestoreAddUnitModal = false;
        addUnitModal.show();
      }
    });

    occupiedByModalElement.querySelectorAll('[data-occupied-by]').forEach(function (button) {
      button.addEventListener('click', function () {
        setOccupantRole(button.getAttribute('data-occupied-by'));
      });
    });
  }

  if (occupantInfoModalElement) {
    occupantInfoModalElement.addEventListener('hidden.bs.modal', function () {
      if (advanceToNextOccupantRole && pendingOccupantRoles.length > 0) {
        advanceToNextOccupantRole = false;
        const role = pendingOccupantRoles.shift();
        setTimeout(function () {
          openOccupantInfoModal(role);
        }, 0);
        return;
      }

      if (pendingAddUnitData) {
        pendingAddUnitData = null;
        pendingOccupantRoles = [];
        advanceToNextOccupantRole = false;
      }

      if (shouldRestoreAddUnitModal && addUnitModal) {
        shouldRestoreAddUnitModal = false;
        addUnitModal.show();
      }
    });
  }

  if (submitAddUnitBtn && addUnitForm) {
    submitAddUnitBtn.addEventListener('click', function (event) {
      const availability = addAvailability ? addAvailability.value : '';

      addUnitForm.classList.add('was-validated');
      if (addUnitForm.checkValidity() === false) {
        event.preventDefault();
        event.stopPropagation();
        return;
      }

      const tower = document.getElementById('addTower') ? document.getElementById('addTower').value : '';
      const unit = document.getElementById('addUnit') ? document.getElementById('addUnit').value : '';

      if (availability === 'Occupied') {
        pendingAddUnitData = { tower, unitNo: unit, status: availability };
        openOccupiedByModal();
        return;
      }

      const record = {
        unitNo: unit,
        tower,
        status: availability,
        owner: '-',
        tenant: '-',
      };

      unitRecords.push(record);
      renderTableRows();

      alert(`Unit added successfully!\n\nTower: ${tower}\nUnit: ${unit}\nStatus: ${availability}`);

      addUnitForm.classList.remove('was-validated');
      addUnitForm.reset();
      updateAddUnitCta();

      const modal = bootstrap.Modal.getInstance(document.getElementById('addUnitModal'));
      if (modal) {
        modal.hide();
      }
    });
  }
});