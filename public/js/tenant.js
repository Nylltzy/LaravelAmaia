document.addEventListener('DOMContentLoaded', function(){
  const tenantList = document.getElementById('tenantList');
  const tenantRecords = [];
  const availableUnits = [];
  const csrfToken = document.querySelector('#editTenantForm input[name="_token"]')?.value || '';
  const editInfoModalEl = document.getElementById('editInfoModal');
  const tenantTowerInput = getEditModalField('teTower');
  const tenantUnitInput = getEditModalField('teUnit');
  const tenantOwnerNameInput = getEditModalField('teOwnerName');
  const tenantUnitSuggestionsMenu = getEditModalField('tenantUnitSuggestionsMenu');
  const tenantPaginationSummary = document.getElementById('tenantPaginationSummary');
  const tenantPagination = document.getElementById('tenantPagination');
  const tenantPageSize = 10;
  let tenantCurrentPage = 1;
  let tenantPages = [];
  const pageParams = new URLSearchParams(window.location.search);
  const notificationTenantId = Number(pageParams.get('editTenantId') || 0);
  const notificationFocus = pageParams.get('focus') || '';
  const notificationSource = pageParams.get('source') || '';
  const contractEndModalEl = document.getElementById('editModal');
  const contractEndNameEl = document.getElementById('editName');
  const contractEndTowerEl = document.getElementById('editTower');
  const contractEndUnitEl = document.getElementById('editUnit');
  const contractEndInputEl = document.getElementById('editContractEnd');
  const contractEndSaveBtn = document.getElementById('saveChangesBtn');
  const historicalDocsPanel = document.getElementById('historicalDocsPanel');
  const historicalDocsFiles = document.getElementById('historicalDocsFiles');
  const historicalDocsUploadBtn = document.getElementById('historicalDocsUploadBtn');
  const historicalDocsError = document.getElementById('historicalDocsError');
  const teContractEndInputEl = getEditModalField('teContractEnd');
  const teHistoricalDocsPanel = getEditModalField('teHistoricalDocsPanel');
  const teHistoricalDocsFiles = getEditModalField('teHistoricalDocsFiles');
  const teHistoricalDocsUploadBtn = getEditModalField('teHistoricalDocsUploadBtn');
  const teHistoricalDocsError = getEditModalField('teHistoricalDocsError');
  const teContractDatesRow = getEditModalField('teContractDatesRow');
  const shortTermLeaseCheckbox = getEditModalField('teLeaseTypeShort');
  const longTermLeaseCheckbox = getEditModalField('teLeaseTypeLong');
  const leaseTypeInput = getEditModalField('teLeaseType');
  const leaseAssignmentFields = getEditModalField('teLeaseAssignmentFields');
  const longTermLeaseFields = getEditModalField('teLongTermLeaseFields');
  const longTermPage1Fields = getEditModalField('teLongTermPage1Fields');
  const paginationNumberEls = editInfoModalEl ? Array.from(editInfoModalEl.querySelectorAll('.page-num')) : [];
  const leaseAssignmentRequiredInputs = leaseAssignmentFields
    ? Array.from(leaseAssignmentFields.querySelectorAll('input[required], select[required], textarea[required]'))
    : [];
  const longTermRequiredInputs = longTermPage1Fields
    ? Array.from(longTermPage1Fields.querySelectorAll('input[required], select[required], textarea[required]'))
    : [];
  let hasOpenedFromNotification = false;
  let contractEndTenantId = null;
  let contractEndTenant = null;
  let teUploadTenantId = null;
  let isShortTermLease = false;

  function getEditModalField(id){
    return editInfoModalEl ? editInfoModalEl.querySelector('#' + id) : null;
  }

  function openPrintWindow(tenantId, tenant){
    const params = new URLSearchParams();
    Object.entries(tenant || {}).forEach(([key, value]) => {
      if(value === undefined || value === null || value === ''){
        return;
      }
      params.set(key, String(value));
     });
    const query = params.toString();
    const url = '/tenant/print/' + encodeURIComponent(tenantId) + (query ? '?' + query : '');
    window.open(url, '_blank');
  }

  async function requestJson(url, options){
    const response = await fetch(url, {
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      credentials: 'same-origin',
      ...options
    });

    const payload = await response.json().catch(() => null);
    if(!response.ok){
      const message = payload && payload.message ? payload.message : 'Request failed.';
      throw new Error(message);
    }

    return payload;
  }
  function getSelectedLeaseType(){
    if(shortTermLeaseCheckbox && shortTermLeaseCheckbox.checked){
      return 'Short Term';
    }

    return 'Long Term';
  }

  function buildTenantUpdatePayload(tenant, overrides){
    const payload = {
      tower: tenant.tower ?? null,
      unit: tenant.unit ?? null,
      parking: tenant.parking ?? null,
      contractStart: tenant.contractStart ?? null,
      contractEnd: tenant.contractEnd ?? null,
      leaseType: tenant.leaseType ?? null,
      title: tenant.title ?? null,
      first: tenant.first ?? null,
      middle: tenant.middle ?? null,
      last: tenant.last ?? null,
      birth: tenant.birth ?? null,
      gender: tenant.gender ?? null,
      civil: tenant.civil ?? null,
      nationality: tenant.nationality ?? null,
      acr: tenant.acr ?? null,
      company: tenant.company ?? null,
      profession: tenant.profession ?? null,
      tin: tenant.tin ?? null,
      permanent: tenant.permanent ?? null,
      mailing: tenant.mailing ?? null,
      mobile: tenant.mobile ?? null,
      home: tenant.home ?? null,
      work: tenant.work ?? null,
      emailPersonal: tenant.emailPersonal ?? null,
      emailWork: tenant.emailWork ?? null,
      hobbies: tenant.hobbies ?? null,
      sports: tenant.sports ?? null,
      spouseTitle: tenant.spouseTitle ?? null,
      spouseLast: tenant.spouseLast ?? null,
      spouseFirst: tenant.spouseFirst ?? null,
      spouseMiddle: tenant.spouseMiddle ?? null,
      spouseBirth: tenant.spouseBirth ?? null,
      spouseGender: tenant.spouseGender ?? null,
      spouseCivil: tenant.spouseCivil ?? null,
      spouseNationality: tenant.spouseNationality ?? null,
      spouseCompany: tenant.spouseCompany ?? null,
      spouseProfession: tenant.spouseProfession ?? null,
      spouseTIN: tenant.spouseTIN ?? null,
      spouseMobile: tenant.spouseMobile ?? null,
      spouseHome: tenant.spouseHome ?? null,
      spouseWork: tenant.spouseWork ?? null,
      spouseEmailPersonal: tenant.spouseEmailPersonal ?? null,
      spouseEmailWork: tenant.spouseEmailWork ?? null,
      spouseHobbies: tenant.spouseHobbies ?? null,
      spouseSports: tenant.spouseSports ?? null,
      kids: tenant.kids ?? null,
      relatives: tenant.relatives ?? null,
      helpers: tenant.helpers ?? null,
      needs: tenant.needs ?? null,
      vehicles: tenant.vehicles ?? null,
      emergencyList: tenant.emergencyList ?? null,
      emergencyName: tenant.emergencyName ?? null,
      emergencyRelation: tenant.emergencyRelation ?? null,
      emergencyContact: tenant.emergencyContact ?? null,
    };

    return {
      ...payload,
      ...(overrides || {}),
    };
  }

  function openContractEndModal(tenant){
    if(!contractEndModalEl || !tenant){
      return;
    }

    const tenantId = Number(tenant.id || 0);
    if(!Number.isInteger(tenantId) || tenantId <= 0){
      alert('Unable to identify the tenant for contract update.');
      return;
    }

    contractEndTenantId = tenantId;
    contractEndTenant = tenant;

    const tenantName = tenant.name || [tenant.title, tenant.first, tenant.middle, tenant.last].filter(Boolean).join(' ') || '-';

    if(contractEndNameEl){
      contractEndNameEl.textContent = tenantName;
    }
    if(contractEndTowerEl){
      contractEndTowerEl.textContent = tenant.tower || '-';
    }
    if(contractEndUnitEl){
      contractEndUnitEl.textContent = tenant.unit || '-';
    }

    if(contractEndInputEl){
      contractEndInputEl.value = tenant.contractEnd || '';
      if(tenant.contractStart){
        contractEndInputEl.setAttribute('min', tenant.contractStart);
      } else {
        contractEndInputEl.removeAttribute('min');
      }
      updateHistoricalDocsPanel(historicalDocsPanel, historicalDocsError, contractEndInputEl.value, tenantId);
    }

    const modal = bootstrap.Modal.getOrCreateInstance(contractEndModalEl);
    modal.show();

    if(contractEndInputEl){
      contractEndInputEl.focus();
    }
  }

  function isDateBeforeToday(value){
    if(!value){
      return false;
    }
    const selected = new Date(value + 'T00:00:00');
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    return selected < today;
  }

  function getTenantFullName(tenant){
    if(!tenant){
      return '';
    }

    return [tenant.name, tenant.title, tenant.first, tenant.middle, tenant.last]
      .filter(Boolean)
      .join(' ')
      .trim();
  }

  function toggleVisibility(element, show){
    if(!element){
      return;
    }

    element.classList.toggle('d-none', !show);
  }

  function getMaxEditPage(){
    return isShortTermLease ? 1 : 3;
  }

  function toggleLongTermRequiredFields(enable){
    longTermRequiredInputs.forEach((input) => {
      input.removeAttribute('required');
      setInvalid(input, false);
    });
  }

  function toggleLeaseAssignmentRequiredFields(enable){
    leaseAssignmentRequiredInputs.forEach((input) => {
      input.removeAttribute('required');
      setInvalid(input, false);
    });
  }

  function applyLeaseTypeMode(){
    isShortTermLease = !!(shortTermLeaseCheckbox && shortTermLeaseCheckbox.checked);

    toggleVisibility(leaseAssignmentFields, true);
    toggleVisibility(longTermLeaseFields, !isShortTermLease);
    toggleVisibility(longTermPage1Fields, !isShortTermLease);
    toggleLeaseAssignmentRequiredFields(true);
    toggleLongTermRequiredFields(!isShortTermLease);

    if(isShortTermLease){
      const contractStartInput = getEditModalField('teContractStart');
      if(contractStartInput){
        contractStartInput.value = '';
      }
      if(teContractEndInputEl){
        teContractEndInputEl.value = '';
      }
      hideTenantUnitSuggestions();
      updateHistoricalDocsPanel(teHistoricalDocsPanel, teHistoricalDocsError, '', null);
    }

    paginationNumberEls.forEach((pageNumberEl) => {
      const pageNumber = Number(pageNumberEl.dataset.page || 0);
      pageNumberEl.classList.toggle('d-none', isShortTermLease && pageNumber > 1);
    });

    const maxPage = getMaxEditPage();
    if(currentPage > maxPage){
      currentPage = maxPage;
    }

    showPage(currentPage);
  }

  function setLeaseType(mode){
    if(!shortTermLeaseCheckbox || !longTermLeaseCheckbox){
      return;
    }

    if(mode === 'short'){
      shortTermLeaseCheckbox.checked = true;
      longTermLeaseCheckbox.checked = false;
    } else {
      shortTermLeaseCheckbox.checked = false;
      longTermLeaseCheckbox.checked = true;
    }

    if(leaseTypeInput){
      leaseTypeInput.value = mode === 'short' ? 'Short Term' : 'Long Term';
    }

    applyLeaseTypeMode();
  }

  function clearUploadError(errorEl){
    if(!errorEl){
      return;
    }

    errorEl.innerHTML = '';
  }

  function setUploadButtonState(button, isLoading){
    if(!button){
      return;
    }

    button.disabled = isLoading;
    button.textContent = isLoading ? 'Uploading...' : 'Upload Historical Documents';
  }

  async function uploadHistoricalDocuments({residentId, tower, unit, residentName, files, errorEl, submitBtn}){
    if(!files || !files.length){
      if(errorEl){
        errorEl.innerHTML = '<div class="alert alert-danger mb-0">Please select at least one document to upload.</div>';
      }
      return;
    }

    const formData = new FormData();
    formData.append('residentId', String(residentId));
    formData.append('residentType', 'Tenant');
    formData.append('tower', tower || '');
    formData.append('unit', unit || '');
    formData.append('residentName', residentName || '');
    files.forEach((file) => {
      formData.append('documents[]', file);
    });

    try{
      setUploadButtonState(submitBtn, true);
      if(errorEl){
        clearUploadError(errorEl);
      }

      const response = await fetch('/api/report-documents', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
        },
        credentials: 'same-origin',
        body: formData,
      });

      const payload = await response.json().catch(() => null);
      if(!response.ok){
        const message = payload && payload.message ? payload.message : 'Unable to upload documents.';
        throw new Error(message);
      }

      if(errorEl){
        errorEl.innerHTML = '<div class="alert alert-success mb-0">Historical documents uploaded successfully.</div>';
      }

      if(historicalDocsFiles){
        historicalDocsFiles.value = '';
      }
      if(teHistoricalDocsFiles){
        teHistoricalDocsFiles.value = '';
      }
    } catch(error){
      if(errorEl){
        errorEl.innerHTML = `<div class="alert alert-danger mb-0">${error.message || 'Unable to upload documents.'}</div>`;
      }
    } finally {
      setUploadButtonState(submitBtn, false);
    }
  }

  function updateHistoricalDocsPanel(panel, errorEl, value, tenantId){
    if(!panel){
      return;
    }

    const shouldShow = isDateBeforeToday(value) && tenantId !== null;
    toggleVisibility(panel, shouldShow);
    if(!shouldShow && errorEl){
      clearUploadError(errorEl);
    }
  }

  async function saveContractEndUpdate(){
    if(contractEndTenantId === null){
      return;
    }

    const tenant = tenantRecords.find(record => Number(record.id) === Number(contractEndTenantId));
    if(!tenant){
      alert('Unable to find tenant data for contract update.');
      return;
    }

    if(!contractEndInputEl){
      return;
    }

    const nextContractEnd = (contractEndInputEl.value || '').trim();
    if(nextContractEnd === ''){
      alert('Please select a contract end date.');
      contractEndInputEl.focus();
      return;
    }

    if(tenant.contractStart && nextContractEnd < tenant.contractStart){
      alert('Contract end must be on or after contract start date.');
      contractEndInputEl.focus();
      return;
    }

    const payload = buildTenantUpdatePayload(tenant, {
      contractEnd: nextContractEnd,
    });

    if(contractEndSaveBtn){
      contractEndSaveBtn.disabled = true;
      contractEndSaveBtn.textContent = 'Saving...';
    }

    try{
      const savedTenant = await requestJson('/api/tenants/' + encodeURIComponent(tenant.id), {
        method: 'PUT',
        body: JSON.stringify(payload),
      });

      const targetIndex = tenantRecords.findIndex(record => Number(record.id) === Number(savedTenant.id));
      if(targetIndex >= 0){
        tenantRecords[targetIndex] = savedTenant;
      }

      applyFilters();

      const modal = bootstrap.Modal.getOrCreateInstance(contractEndModalEl);
      modal.hide();
      contractEndTenantId = null;
    } catch(error){
      console.error(error);
      alert(error.message || 'Unable to update contract end.');
    } finally {
      if(contractEndSaveBtn){
        contractEndSaveBtn.disabled = false;
        contractEndSaveBtn.textContent = 'Save Contract End';
      }
    }
  }

  if(contractEndInputEl){
    contractEndInputEl.addEventListener('input', function(){
      updateHistoricalDocsPanel(historicalDocsPanel, historicalDocsError, contractEndInputEl.value, contractEndTenantId);
    });
  }

  if(historicalDocsUploadBtn){
    historicalDocsUploadBtn.addEventListener('click', function(){
      if(contractEndTenantId === null || !contractEndTenant){
        return;
      }

      uploadHistoricalDocuments({
        residentId: contractEndTenantId,
        tower: contractEndTenant.tower || '',
        unit: contractEndTenant.unit || '',
        residentName: getTenantFullName(contractEndTenant),
        files: Array.from(historicalDocsFiles?.files || []),
        errorEl: historicalDocsError,
        submitBtn: historicalDocsUploadBtn,
      });
    });
  }

  if(teContractEndInputEl){
    teContractEndInputEl.addEventListener('input', function(){
      updateHistoricalDocsPanel(teHistoricalDocsPanel, teHistoricalDocsError, teContractEndInputEl.value, teUploadTenantId);
    });
  }

  if(teHistoricalDocsUploadBtn){
    teHistoricalDocsUploadBtn.addEventListener('click', function(){
      const existingTenant = editModalIndex >= 0 ? tenantRecords[editModalIndex] : null;
      const tenantId = existingTenant ? Number(existingTenant.id) : teUploadTenantId;
      if(tenantId === null || tenantId <= 0 || !existingTenant){
        if(teHistoricalDocsError){
          teHistoricalDocsError.innerHTML = '<div class="alert alert-danger mb-0">Save or load an existing tenant before uploading historical documents.</div>';
        }
        return;
      }

      uploadHistoricalDocuments({
        residentId: tenantId,
        tower: existingTenant.tower || '',
        unit: existingTenant.unit || '',
        residentName: getTenantFullName(existingTenant),
        files: Array.from(teHistoricalDocsFiles?.files || []),
        errorEl: teHistoricalDocsError,
        submitBtn: teHistoricalDocsUploadBtn,
      });
    });
  }

  if(contractEndSaveBtn){
    contractEndSaveBtn.addEventListener('click', function(){
      saveContractEndUpdate();
    });
  }

  if(contractEndModalEl){
    contractEndModalEl.addEventListener('hidden.bs.modal', function(){
      contractEndTenantId = null;
      contractEndTenant = null;
      if(contractEndInputEl){
        contractEndInputEl.value = '';
        contractEndInputEl.removeAttribute('min');
      }
      if(historicalDocsPanel){
        toggleVisibility(historicalDocsPanel, false);
      }
      if(historicalDocsError){
        clearUploadError(historicalDocsError);
      }
      if(historicalDocsFiles){
        historicalDocsFiles.value = '';
      }
    });
  }

  if(editInfoModalEl){
    editInfoModalEl.addEventListener('hidden.bs.modal', function(){
      if(teHistoricalDocsPanel){
        toggleVisibility(teHistoricalDocsPanel, false);
      }
      if(teHistoricalDocsError){
        clearUploadError(teHistoricalDocsError);
      }
      if(teHistoricalDocsFiles){
        teHistoricalDocsFiles.value = '';
      }
    });
  }

  async function loadTenants(){
    try{
      const data = await requestJson('/api/tenants');
      tenantRecords.splice(0, tenantRecords.length, ...(Array.isArray(data) ? data : []));
      applyFilters();
      maybeOpenNotificationTenantEditor();
    } catch(error){
      console.error(error);
      alert('Unable to load tenant records from the database.');
    }
  }

  async function loadUnits(){
    try{
      const data = await requestJson('/api/units');
      availableUnits.splice(0, availableUnits.length, ...(Array.isArray(data) ? data : []));
      refreshTenantUnitSuggestions();
    } catch(error){
      console.error(error);
    }
  }

  function normalizeValue(value){
    return String(value || '').trim().toLowerCase();
  }

  function getTenantCurrentUnitKey(){
    if(editModalIndex < 0 || !tenantRecords[editModalIndex]){
      return '';
    }

    const currentTenant = tenantRecords[editModalIndex];

    return `${normalizeValue(currentTenant.tower)}|${normalizeValue(currentTenant.unit)}`;
  }

  function getTenantMatchedUnit(){
    if(!tenantTowerInput || !tenantUnitInput){
      return null;
    }

    const tower = normalizeValue(tenantTowerInput.value);
    const unit = normalizeValue(tenantUnitInput.value);
    if(tower === '' || unit === ''){
      return null;
    }

    return availableUnits.find((entry) => {
      return normalizeValue(entry.tower) === tower
        && normalizeValue(entry.unitNo) === unit;
    }) || null;
  }

  function getTenantUnitOwnerName(){
    const matchedUnit = getTenantMatchedUnit();
    const ownerName = matchedUnit && matchedUnit.owner && matchedUnit.owner !== '-'
      ? matchedUnit.owner
      : '';

    return ownerName || 'No owner assigned to this unit.';
  }

  function refreshTenantOwnerName(){
    if(!tenantOwnerNameInput){
      return;
    }

    tenantOwnerNameInput.value = getTenantUnitOwnerName();
  }

  function isTenantUnitOccupied(entry){
    if(!entry){
      return false;
    }

    return ['occupied', 'owner occupied', 'tenant occupied'].includes(normalizeValue(entry.status));
  }

  function hideTenantUnitSuggestions(){
    if(!tenantUnitSuggestionsMenu){
      return;
    }

    tenantUnitSuggestionsMenu.classList.add('d-none');
    tenantUnitSuggestionsMenu.innerHTML = '';
  }

  function refreshTenantUnitSuggestions(){
    if(!tenantUnitSuggestionsMenu || !tenantUnitInput){
      return;
    }

    const tower = normalizeValue(tenantTowerInput ? tenantTowerInput.value : '');
    const search = normalizeValue(tenantUnitInput.value);

    if(tower === ''){
      hideTenantUnitSuggestions();
      return;
    }

    const seenUnits = new Set();
    const filteredUnits = availableUnits
      .filter((entry) => tower !== '' && normalizeValue(entry.tower) === tower)
      .filter((entry) => search === '' || normalizeValue(entry.unitNo).startsWith(search))
      .sort((left, right) => String(left.unitNo).localeCompare(String(right.unitNo), undefined, { numeric: true }))
      .filter((entry) => {
        const unitKey = normalizeValue(entry.unitNo);
        if(seenUnits.has(unitKey)){
          return false;
        }
        seenUnits.add(unitKey);
        return true;
      });

    if(filteredUnits.length === 0){
      hideTenantUnitSuggestions();
      return;
    }

    tenantUnitSuggestionsMenu.innerHTML = filteredUnits
      .map((entry) => {
        const statusLabel = entry.status || 'Vacant';
        const statusClass = isTenantUnitOccupied(entry) ? 'text-bg-success' : statusLabel === 'Under Maintenance' ? 'text-bg-info' : 'text-bg-warning';
        return `<button type="button" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between gap-3" data-unit-value="${String(entry.unitNo).replace(/"/g, '&quot;')}"><span>${entry.unitNo}</span><span class="badge ${statusClass}">${statusLabel}</span></button>`;
      })
      .join('');
    tenantUnitSuggestionsMenu.scrollTop = 0;
    tenantUnitSuggestionsMenu.classList.remove('d-none');
  }

  function validateTenantUnitAvailability(shouldAlert){
    if(!tenantUnitInput){
      return true;
    }

    const tower = normalizeValue(tenantTowerInput ? tenantTowerInput.value : '');
    const unit = normalizeValue(tenantUnitInput.value);
    const matchedUnit = getTenantMatchedUnit();
    const isOccupied = isTenantUnitOccupied(matchedUnit);
    const hasTypedUnit = tower !== '' && unit !== '';
    const isCompleteUnitSearch = unit.length >= 3;
    const unitDoesNotExist = hasTypedUnit && isCompleteUnitSearch && !matchedUnit;
    const selectedKey = matchedUnit
      ? `${normalizeValue(matchedUnit.tower)}|${normalizeValue(matchedUnit.unitNo)}`
      : '';
    const currentKey = getTenantCurrentUnitKey();
    const conflictsWithAnotherRecord = isOccupied && selectedKey !== '' && selectedKey !== currentKey;
    const hasUnitConflict = unitDoesNotExist || conflictsWithAnotherRecord;
    const message = unitDoesNotExist ? 'This unit does not exist.' : 'This unit is occupied.';

    setInvalid(tenantUnitInput, hasUnitConflict, hasUnitConflict ? message : '');

    const alertKey = unitDoesNotExist ? `missing|${tower}|${unit}` : selectedKey;
    if(hasUnitConflict && shouldAlert){
      tenantUnitInput.dataset.occupiedAlertShown = alertKey;
    }

    if(!hasUnitConflict){
      tenantUnitInput.dataset.occupiedAlertShown = '';
    }

    return !hasUnitConflict;
  }

  function getResidentStatus(item){
    const contractEnd = (item.contractEnd || '').trim();
    if(contractEnd === ''){
      return 'Active';
    }

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const contractEndDate = new Date(contractEnd + 'T00:00:00');
    if(Number.isNaN(contractEndDate.getTime())){
      return 'Active';
    }

    return contractEndDate >= today ? 'Active' : 'Inactive';
  }

  function renderStatusBadge(status){
    const badgeClass = status === 'Active' ? 'text-bg-success' : 'text-bg-secondary';

    return `<span class="badge ${badgeClass}">${status}</span>`;
  }

  function getLeaseType(item){
    if(item && item.leaseType){
      return item.leaseType;
    }

    return (item && (item.contractEnd || '').trim() === '') ? 'Short Term' : 'Long Term';
  }

  function renderLeaseTypeBadge(leaseType){
    const badgeClass = leaseType === 'Short Term' ? 'text-bg-info' : 'text-bg-primary';

    return `<span class="badge ${badgeClass}">${leaseType}</span>`;
  }

  function getTenantPages(entries){
    const pages = [];
    for (let i = 0; i < entries.length; i += tenantPageSize) {
      pages.push(entries.slice(i, i + tenantPageSize));
    }
    return pages;
  }

  function renderTenantPagination(pages, totalItems){
    const totalPages = pages.length;

    if (tenantPaginationSummary){
      if (totalItems === 0) {
        tenantPaginationSummary.textContent = 'Showing 0 tenants';
      } else {
        const currentPageEntries = pages[tenantCurrentPage - 1] || [];
        const firstIndex = (tenantCurrentPage - 1) * tenantPageSize + 1;
        const lastIndex = firstIndex + currentPageEntries.length - 1;
        tenantPaginationSummary.textContent = `Showing ${firstIndex}-${lastIndex} of ${totalItems} tenants`;
      }
    }

    if (!tenantPagination) {
      return;
    }

    tenantPagination.innerHTML = '';

    if (totalPages <= 1) {
      return;
    }

    const appendPageItem = function(label, page, disabled, active, type = 'page'){
      const li = document.createElement('li');
      li.className = `page-item${disabled ? ' disabled' : ''}${active ? ' active' : ''}${type === 'arrow' ? ' page-arrow-item' : ''}${type === 'ellipsis' ? ' page-ellipsis-item' : ''}`;

      if (type === 'ellipsis') {
        const span = document.createElement('span');
        span.className = 'page-link';
        span.textContent = label;
        li.appendChild(span);
        tenantPagination.appendChild(li);
        return;
      }

      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'page-link';
      button.setAttribute('aria-label', type === 'arrow' ? label : `Page ${label}`);
      button.textContent = label;
      button.disabled = disabled;
      button.addEventListener('click', function(){
        if (disabled || page === tenantCurrentPage) {
          return;
        }

        tenantCurrentPage = page;
        renderTenantPage(pages, totalItems);
      });

      li.appendChild(button);
      tenantPagination.appendChild(li);
    };

    appendPageItem('‹', tenantCurrentPage - 1, tenantCurrentPage === 1, false, 'arrow');

    for (let page = 1; page <= totalPages; page++) {
      appendPageItem(String(page), page, false, page === tenantCurrentPage);
    }

    appendPageItem('›', tenantCurrentPage + 1, tenantCurrentPage === totalPages, false, 'arrow');
  }

  function renderTenantPage(pages, totalItems){
    renderList(pages[tenantCurrentPage - 1] || []);
    renderTenantPagination(pages, totalItems);
  }
  // render list from an array of entries where each item has {item, index}
  function renderList(entries){
    tenantList.innerHTML='';
    if(!entries.length){
      const emptyRow = document.createElement('tr');
      emptyRow.innerHTML = `
        <td colspan="5" class="text-center text-muted py-4">No tenants found.</td>
      `;
      tenantList.appendChild(emptyRow);
      return;
    }
    entries.forEach(({item, index})=>{
      const row = document.createElement('tr');
      row.innerHTML = `
        <td class="fw-semibold">${item.name}</td>
        <td class="text-center">${item.tower || ''}</td>
        <td class="text-center">${item.unit}</td>
        <td class="text-center">${renderLeaseTypeBadge(getLeaseType(item))}</td>
        <td class="text-center tenant-actions">
          <button class="btn btn-sm btn-outline-primary view-btn" data-idx="${index}" title="View"><i class="bi bi-eye"></i></button>
          <button class="btn btn-sm btn-outline-secondary edit-btn" data-idx="${index}" title="Edit"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-outline-danger delete-btn" data-idx="${index}" title="Delete"><i class="bi bi-trash"></i></button>
        </td>
      `;
      tenantList.appendChild(row);
    });
  }

  // apply current filters (search, tower, sort) and render
  function applyFilters(){
    const q = (document.getElementById('tenantSearch').value||'').toLowerCase().trim();
    const tower = document.getElementById('towerFilter') ? document.getElementById('towerFilter').value : 'all';
    const sort = document.getElementById('sortOrder') ? document.getElementById('sortOrder').value : 'newest';

    let filtered = tenantRecords.map((it, idx)=> ({item: it, index: idx}));
    if(tower && tower !== 'all') filtered = filtered.filter(e=> e.item.tower === tower);
    if(q) filtered = filtered.filter(e=> (e.item.name||'').toLowerCase().includes(q) || (e.item.unit||'').toLowerCase().includes(q));
    filtered.sort((a,b)=>{
      const da = new Date(a.item.date).getTime() || 0;
      const db = new Date(b.item.date).getTime() || 0;
      return sort === 'oldest' ? da - db : db - da;
    });
    tenantPages = getTenantPages(filtered);
    tenantCurrentPage = Math.min(Math.max(tenantCurrentPage, 1), tenantPages.length || 1);
    renderTenantPage(tenantPages, filtered.length);
  }

  // initial render using filters (no search)
  applyFilters();
  loadTenants();
  loadUnits();

  tenantList.addEventListener('click', function(e){
    const viewBtn = e.target.closest('.view-btn');
    const editBtn = e.target.closest('.edit-btn');
    const deleteBtn = e.target.closest('.delete-btn');
    
    if(viewBtn){
      const idx = viewBtn.dataset.idx;
      const tenant = tenantRecords[idx];
      // populate modal fields
      document.getElementById('teTower').textContent = tenant.tower || '-';
      document.getElementById('teUnit').textContent = tenant.unit || '-';
      document.getElementById('teViewOwnerName').textContent = tenant.ownerName || '-';
      document.getElementById('teName').textContent = tenant.name || '-';
      document.getElementById('teContractStart').textContent = tenant.contractStart || '-';
      document.getElementById('teContractEnd').textContent = tenant.contractEnd || '-';
      document.getElementById('teTIN').textContent = tenant.tin || '-';
      document.getElementById('teACR').textContent = tenant.acr || '-';
      document.getElementById('teSpouse').textContent = tenant.spouse || '-';
      document.getElementById('teKids').textContent = tenant.kids || '-';
      document.getElementById('teContact').textContent = tenant.contact || '-';
      document.getElementById('teRelatives').textContent = tenant.relatives || '-';
      document.getElementById('teHelpers').textContent = tenant.helpers || '-';
      document.getElementById('teNeeds').textContent = tenant.needs || '-';
      document.getElementById('teVehicles').textContent = tenant.vehicles || '-';

      const modalEl = document.getElementById('viewInfoModal');
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
      const printBtn = document.getElementById('printBtn');
      printBtn.onclick = function(){
        const tenantId = tenantRecords[idx].id || idx;
        openPrintWindow(tenantId, tenantRecords[idx]);
      };
    } else if(editBtn){
      const idx = editBtn.dataset.idx;
      const tenant = tenantRecords[idx];
      openEditModalWith(tenant);
    } else if(deleteBtn){
      const idx = deleteBtn.dataset.idx;
      if(confirm('Are you sure you want to delete this tenant record?')){
        const tenant = tenantRecords[idx];
        if(!tenant || !tenant.id){
          tenantRecords.splice(idx, 1);
          applyFilters();
          return;
        }
        requestJson('/api/tenants/' + encodeURIComponent(tenant.id), {
          method: 'DELETE'
        }).then(() => {
          tenantRecords.splice(idx, 1);
          applyFilters();
        }).catch(error => {
          console.error(error);
          alert('Unable to delete tenant record.');
        });
      }
    }
  });

  const searchInput = document.getElementById('tenantSearch');
  const searchBtn = document.getElementById('searchBtn');
  if(searchBtn){
    searchBtn.addEventListener('click', function(){ applyFilters(); });
  }
  if(searchInput){
    searchInput.addEventListener('input', function(){ applyFilters(); });
    searchInput.addEventListener('keypress', function(e){
      if(e.key === 'Enter'){
        e.preventDefault();
        applyFilters();
      }
    });
  }

  // wire tower and sort selects
  const towerSelect = document.getElementById('towerFilter');
  const sortSelect = document.getElementById('sortOrder');

  if(towerSelect) towerSelect.addEventListener('change', applyFilters);
  if(sortSelect) sortSelect.addEventListener('change', applyFilters);

  document.getElementById('addTenantBtn').addEventListener('click', function(){ openEditModalWith({}); });

  // Documents modal filtering and view toggle
  const docsContainer = document.getElementById('documentsContainer');
  const docsToolbar = document.getElementById('docsToolbar');
  const docCategory = document.getElementById('docCategory');
  const docViewList = document.getElementById('docViewList');
  const docViewGrid = document.getElementById('docViewGrid');
  const docsUploadToggle = document.getElementById('docsUploadToggle');
  const docsUploadPanel = document.getElementById('docsUploadPanel');

  function applyDocFilters(){
    if(!docsContainer || !docCategory) return;
    const category = docCategory.value;
    docsContainer.querySelectorAll('.doc-card').forEach(card=>{
      const match = category === 'all' || card.dataset.category === category;
      card.classList.toggle('d-none', !match);
    });
  }

  function setDocView(view){
    if(!docsContainer) return;
    docsContainer.classList.toggle('view-grid', view === 'grid');
    docsContainer.classList.toggle('view-list', view === 'list');
  }

  if(docCategory) docCategory.addEventListener('change', applyDocFilters);
  if(docViewList) docViewList.addEventListener('change', ()=> setDocView('list'));
  if(docViewGrid) docViewGrid.addEventListener('change', ()=> setDocView('grid'));
  if(docsUploadToggle && docsUploadPanel){
    docsUploadToggle.addEventListener('click', function(){
      docsUploadPanel.classList.toggle('d-none');
      if(docsToolbar) docsToolbar.classList.toggle('d-none');
      if(docsContainer) docsContainer.classList.toggle('d-none');
    });
  }
  setDocView('list');
  applyDocFilters();

  // Ensure upload panel is hidden when documents modal opens
  const viewDocumentsModal = document.getElementById('viewDocumentsModal');
  if(viewDocumentsModal){
    viewDocumentsModal.addEventListener('shown.bs.modal', function(){
      if(docsUploadPanel) docsUploadPanel.classList.add('d-none');
      if(docsToolbar) docsToolbar.classList.remove('d-none');
      if(docsContainer) docsContainer.classList.remove('d-none');
    });
  }

  const kidsTableBody = document.getElementById('kidsTableBody');
  const addKidRowBtn = document.getElementById('addKidRowBtn');
  const kidsRowTemplate = kidsTableBody && kidsTableBody.querySelector('tr')
    ? kidsTableBody.querySelector('tr').cloneNode(true)
    : null;

  function createKidsRow(values){
    if(!kidsRowTemplate) return null;
    const row = kidsRowTemplate.cloneNode(true);
    const data = values || [];
    row.querySelector('.kid-name').value = data[0] || '';
    row.querySelector('.kid-gender').value = data[1] || '';
    row.querySelector('.kid-age').value = data[2] || '';
    row.querySelector('.kid-birthdate').value = data[3] || '';
    row.querySelector('.kid-grade').value = data[4] || '';
    return row;
  }

  function ensureSingleEmptyKidsRow(){
    if(!kidsTableBody) return;
    kidsTableBody.innerHTML = '';
    const row = createKidsRow();
    if(row) kidsTableBody.appendChild(row);
  }

  function fillKidsTableFromHidden(value){
    if(!kidsTableBody) return;
    const lines = (value || '').split(/\r?\n/).map(line => line.trim()).filter(Boolean);
    if(!lines.length){
      ensureSingleEmptyKidsRow();
      return;
    }
    kidsTableBody.innerHTML = '';
    lines.forEach(line => {
      const parts = line.split('|').map(part => part.trim());
      const row = createKidsRow(parts);
      if(row) kidsTableBody.appendChild(row);
    });
  }

  function syncKidsTableToHidden(){
    const hidden = getEditModalField('teKids');
    if(!hidden || !kidsTableBody) return;
    const rows = Array.from(kidsTableBody.querySelectorAll('tr'));
    const serialized = rows
      .map(row => ([
        row.querySelector('.kid-name').value.trim(),
        row.querySelector('.kid-gender').value.trim(),
        row.querySelector('.kid-age').value.trim(),
        row.querySelector('.kid-birthdate').value.trim(),
        row.querySelector('.kid-grade').value.trim()
      ]))
      .filter(parts => parts.some(Boolean))
      .map(parts => parts.join('|'))
      .join('\n');
    hidden.value = serialized;
  }

  if(addKidRowBtn && kidsTableBody){
    addKidRowBtn.addEventListener('click', function(){
      const row = createKidsRow();
      if(row) kidsTableBody.appendChild(row);
    });
  }

  const relativesTableBody = document.getElementById('relativesTableBody');
  const addRelativeRowBtn = document.getElementById('addRelativeRowBtn');
  const relativesRowTemplate = relativesTableBody && relativesTableBody.querySelector('tr')
    ? relativesTableBody.querySelector('tr').cloneNode(true)
    : null;

  function createRelativeRow(values){
    if(!relativesRowTemplate) return null;
    const row = relativesRowTemplate.cloneNode(true);
    const data = values || [];
    row.querySelector('.relative-name').value = data[0] || '';
    row.querySelector('.relative-age').value = data[1] || '';
    row.querySelector('.relative-relation').value = data[2] || '';
    return row;
  }

  function ensureSingleEmptyRelativeRow(){
    if(!relativesTableBody) return;
    relativesTableBody.innerHTML = '';
    const row = createRelativeRow();
    if(row) relativesTableBody.appendChild(row);
  }

  function fillRelativesTableFromHidden(value){
    if(!relativesTableBody) return;
    const lines = (value || '').split(/\r?\n/).map(line => line.trim()).filter(Boolean);
    if(!lines.length){
      ensureSingleEmptyRelativeRow();
      return;
    }
    relativesTableBody.innerHTML = '';
    lines.forEach(line => {
      const parts = line.split('|').map(part => part.trim());
      const row = createRelativeRow(parts);
      if(row) relativesTableBody.appendChild(row);
    });
  }

  function syncRelativesTableToHidden(){
    const hidden = getEditModalField('teRelatives');
    if(!hidden || !relativesTableBody) return;
    const rows = Array.from(relativesTableBody.querySelectorAll('tr'));
    const serialized = rows
      .map(row => ([
        row.querySelector('.relative-name').value.trim(),
        row.querySelector('.relative-age').value.trim(),
        row.querySelector('.relative-relation').value.trim()
      ]))
      .filter(parts => parts.some(Boolean))
      .map(parts => parts.join('|'))
      .join('\n');
    hidden.value = serialized;
  }

  if(addRelativeRowBtn && relativesTableBody){
    addRelativeRowBtn.addEventListener('click', function(){
      const row = createRelativeRow();
      if(row) relativesTableBody.appendChild(row);
    });
  }

  const helpersTableBody = document.getElementById('helpersTableBody');
  const addHelperRowBtn = document.getElementById('addHelperRowBtn');
  const helpersRowTemplate = helpersTableBody && helpersTableBody.querySelector('tr')
    ? helpersTableBody.querySelector('tr').cloneNode(true)
    : null;

  function createHelperRow(values){
    if(!helpersRowTemplate) return null;
    const row = helpersRowTemplate.cloneNode(true);
    const data = values || [];
    row.querySelector('.helper-name').value = data[0] || '';
    row.querySelector('.helper-position').value = data[1] || '';
    row.querySelector('.helper-stayin').checked = /^(yes|true|1)$/i.test(data[2] || '');
    row.querySelector('.helper-stayout').checked = /^(yes|true|1)$/i.test(data[3] || '');
    row.querySelector('.helper-dayoff').value = data[4] || '';
    return row;
  }

  function ensureSingleEmptyHelperRow(){
    if(!helpersTableBody) return;
    helpersTableBody.innerHTML = '';
    const row = createHelperRow();
    if(row) helpersTableBody.appendChild(row);
  }

  function fillHelpersTableFromHidden(value){
    if(!helpersTableBody) return;
    const lines = (value || '').split(/\r?\n/).map(line => line.trim()).filter(Boolean);
    if(!lines.length){
      ensureSingleEmptyHelperRow();
      return;
    }
    helpersTableBody.innerHTML = '';
    lines.forEach(line => {
      const parts = line.split('|').map(part => part.trim());
      const row = createHelperRow(parts);
      if(row) helpersTableBody.appendChild(row);
    });
  }

  function syncHelpersTableToHidden(){
    const hidden = getEditModalField('teHelpers');
    if(!hidden || !helpersTableBody) return;
    const rows = Array.from(helpersTableBody.querySelectorAll('tr'));
    const serialized = rows
      .map(row => ([
        row.querySelector('.helper-name').value.trim(),
        row.querySelector('.helper-position').value.trim(),
        row.querySelector('.helper-stayin').checked ? 'Yes' : 'No',
        row.querySelector('.helper-stayout').checked ? 'Yes' : 'No',
        row.querySelector('.helper-dayoff').value.trim()
      ]))
      .filter(parts => parts[0] || parts[1] || parts[4] || parts[2] === 'Yes' || parts[3] === 'Yes')
      .map(parts => parts.join('|'))
      .join('\n');
    hidden.value = serialized;
  }

  if(addHelperRowBtn && helpersTableBody){
    addHelperRowBtn.addEventListener('click', function(){
      const row = createHelperRow();
      if(row) helpersTableBody.appendChild(row);
    });
  }

  const needsTableBody = document.getElementById('needsTableBody');
  const addNeedRowBtn = document.getElementById('addNeedRowBtn');
  const needsRowTemplate = needsTableBody && needsTableBody.querySelector('tr')
    ? needsTableBody.querySelector('tr').cloneNode(true)
    : null;

  function createNeedRow(values){
    if(!needsRowTemplate) return null;
    const row = needsRowTemplate.cloneNode(true);
    const data = values || [];
    row.querySelector('.need-name').value = data[0] || '';
    row.querySelector('.need-pwd').checked = /^(yes|true|1)$/i.test(data[1] || '');
    row.querySelector('.need-others').checked = /^(yes|true|1)$/i.test(data[2] || '');
    row.querySelector('.need-description').value = data[3] || '';
    return row;
  }

  function fillNeedsTableFromHidden(value){
    if(!needsTableBody) return;
    const lines = (value || '').split(/\r?\n/).map(line => line.trim()).filter(Boolean);
    needsTableBody.innerHTML = '';
    if(!lines.length){
      const row = createNeedRow();
      if(row) needsTableBody.appendChild(row);
      return;
    }
    lines.forEach(line => {
      const row = createNeedRow(line.split('|').map(part => part.trim()));
      if(row) needsTableBody.appendChild(row);
    });
  }

  function syncNeedsTableToHidden(){
    const hidden = getEditModalField('teNeeds');
    if(!hidden || !needsTableBody) return;
    const serialized = Array.from(needsTableBody.querySelectorAll('tr'))
      .map(row => ([
        row.querySelector('.need-name').value.trim(),
        row.querySelector('.need-pwd').checked ? 'Yes' : 'No',
        row.querySelector('.need-others').checked ? 'Yes' : 'No',
        row.querySelector('.need-description').value.trim()
      ]))
      .filter(parts => parts[0] || parts[3] || parts[1] === 'Yes' || parts[2] === 'Yes')
      .map(parts => parts.join('|'))
      .join('\n');
    hidden.value = serialized;
  }

  if(addNeedRowBtn && needsTableBody){
    addNeedRowBtn.addEventListener('click', function(){
      const row = createNeedRow();
      if(row) needsTableBody.appendChild(row);
    });
  }

  const vehiclesTableBody = document.getElementById('vehiclesTableBody');
  const addVehicleRowBtn = document.getElementById('addVehicleRowBtn');
  const vehiclesRowTemplate = vehiclesTableBody && vehiclesTableBody.querySelector('tr')
    ? vehiclesTableBody.querySelector('tr').cloneNode(true)
    : null;

  function createVehicleRow(values){
    if(!vehiclesRowTemplate) return null;
    const row = vehiclesRowTemplate.cloneNode(true);
    const data = values || [];
    row.querySelector('.vehicle-type').value = data[0] || '';
    row.querySelector('.vehicle-brand').value = data[1] || '';
    row.querySelector('.vehicle-model').value = data[2] || '';
    row.querySelector('.vehicle-color').value = data[3] || '';
    row.querySelector('.vehicle-plate').value = data[4] || '';
    return row;
  }

  function fillVehiclesTableFromHidden(value){
    if(!vehiclesTableBody) return;
    const lines = (value || '').split(/\r?\n/).map(line => line.trim()).filter(Boolean);
    vehiclesTableBody.innerHTML = '';
    if(!lines.length){
      const row = createVehicleRow();
      if(row) vehiclesTableBody.appendChild(row);
      return;
    }
    lines.forEach(line => {
      const row = createVehicleRow(line.split('|').map(part => part.trim()));
      if(row) vehiclesTableBody.appendChild(row);
    });
  }

  function syncVehiclesTableToHidden(){
    const hidden = getEditModalField('teVehicles');
    if(!hidden || !vehiclesTableBody) return;
    const serialized = Array.from(vehiclesTableBody.querySelectorAll('tr'))
      .map(row => ([
        row.querySelector('.vehicle-type').value.trim(),
        row.querySelector('.vehicle-brand').value.trim(),
        row.querySelector('.vehicle-model').value.trim(),
        row.querySelector('.vehicle-color').value.trim(),
        row.querySelector('.vehicle-plate').value.trim()
      ]))
      .filter(parts => parts.some(Boolean))
      .map(parts => parts.join('|'))
      .join('\n');
    hidden.value = serialized;
  }

  if(addVehicleRowBtn && vehiclesTableBody){
    addVehicleRowBtn.addEventListener('click', function(){
      const row = createVehicleRow();
      if(row) vehiclesTableBody.appendChild(row);
    });
  }

  const emergencyTableBody = document.getElementById('emergencyTableBody');
  const addEmergencyRowBtn = document.getElementById('addEmergencyRowBtn');
  const emergencyRowTemplate = emergencyTableBody && emergencyTableBody.querySelector('tr')
    ? emergencyTableBody.querySelector('tr').cloneNode(true)
    : null;

  function createEmergencyRow(values){
    if(!emergencyRowTemplate) return null;
    const row = emergencyRowTemplate.cloneNode(true);
    const data = values || [];
    row.querySelector('.teEmergencyName').value = data[0] || '';
    row.querySelector('.teEmergencyRelation').value = data[1] || '';
    row.querySelector('.teEmergencyContact').value = data[2] || '';
    return row;
  }

  function fillEmergencyTable(value, name, relation, contact){
    if(!emergencyTableBody) return;
    const lines = (value || '').split(/\r?\n/).map(line => line.trim()).filter(Boolean);
    emergencyTableBody.innerHTML = '';
    if(lines.length){
      lines.forEach(line => {
        const row = createEmergencyRow(line.split('|').map(part => part.trim()));
        if(row) emergencyTableBody.appendChild(row);
      });
      return;
    }
    if(name || relation || contact){
      const row = createEmergencyRow([name, relation, contact]);
      if(row) emergencyTableBody.appendChild(row);
      return;
    }
    const row = createEmergencyRow();
    if(row) emergencyTableBody.appendChild(row);
  }

  function syncEmergencyTable(){
    const listHidden = getEditModalField('teEmergencyList');
    const nameHidden = getEditModalField('teEmergencyName');
    const relationHidden = getEditModalField('teEmergencyRelation');
    const contactHidden = getEditModalField('teEmergencyContact');
    if(!emergencyTableBody) return;
    const rows = Array.from(emergencyTableBody.querySelectorAll('tr'))
      .map(row => ([
        row.querySelector('.teEmergencyName').value.trim(),
        row.querySelector('.teEmergencyRelation').value.trim(),
        row.querySelector('.teEmergencyContact').value.trim()
      ]))
      .filter(parts => parts.some(Boolean));
    if(listHidden) listHidden.value = rows.map(parts => parts.join('|')).join('\n');
    const first = rows[0] || ['', '', ''];
    if(nameHidden) nameHidden.value = first[0];
    if(relationHidden) relationHidden.value = first[1];
    if(contactHidden) contactHidden.value = first[2];
  }

  if(addEmergencyRowBtn && emergencyTableBody){
    addEmergencyRowBtn.addEventListener('click', function(){
      const row = createEmergencyRow();
      if(row) emergencyTableBody.appendChild(row);
    });
  }
  function maybeOpenNotificationTenantEditor(){
    if(hasOpenedFromNotification){
      return;
    }

    if(notificationSource !== 'notification' || notificationFocus !== 'contractEnd'){
      return;
    }

    if(!Number.isInteger(notificationTenantId) || notificationTenantId <= 0){
      return;
    }

    const tenant = tenantRecords.find(record => Number(record.id) === notificationTenantId);
    if(!tenant){
      return;
    }

    hasOpenedFromNotification = true;
    openContractEndModal(tenant);

    if(window.history && typeof window.history.replaceState === 'function'){
      const cleanedUrl = new URL(window.location.href);
      cleanedUrl.searchParams.delete('editTenantId');
      cleanedUrl.searchParams.delete('focus');
      cleanedUrl.searchParams.delete('source');
      const cleanedSearch = cleanedUrl.searchParams.toString();
      window.history.replaceState({}, '', cleanedUrl.pathname + (cleanedSearch ? '?' + cleanedSearch : ''));
    }
  }

  // Edit modal flow
  function openEditModalWith(tenant){
    // fill inputs inside the edit modal (scoped) and guard against missing elements
    const editModalEl = document.getElementById('editInfoModal');
    function setVal(id, value){
      const el = editModalEl.querySelector('#' + id);
      if(!el){ console.warn('edit modal missing element', id); return; }
      if(el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT') el.value = value || '';
      else el.textContent = value || '';
    }

    // page 1
    setVal('teTower', tenant.tower);
    setVal('teUnit', tenant.unit);
    setVal('teOwnerName', tenant.ownerName || getTenantUnitOwnerName());
    setVal('teParking', tenant.parking);
    setVal('teContractStart', tenant.contractStart);
    setVal('teContractEnd', tenant.contractEnd);
    teUploadTenantId = Number(tenant.id || 0) > 0 ? Number(tenant.id) : null;
    updateHistoricalDocsPanel(teHistoricalDocsPanel, teHistoricalDocsError, tenant.contractEnd || '', teUploadTenantId);
    setVal('teTitle', tenant.title);
    setVal('teLast', tenant.last || tenant.name);
    setVal('teFirst', tenant.first);
    setVal('teMiddle', tenant.middle);
    setVal('teGender', tenant.gender);
    setVal('teBirth', tenant.birth);
    setVal('teCivil', tenant.civil);
    setVal('teNationality', tenant.nationality);
    setVal('teCompany', tenant.company);
    setVal('teProfession', tenant.profession);
    setVal('teTIN', tenant.tin);
    setVal('teACR', tenant.acr);

    // page 1 (continued): addresses/contacts
    setVal('tePermanent', tenant.permanent);
    setVal('teMailing', tenant.mailing);
    setVal('teMobile', tenant.mobile);
    setVal('teHome', tenant.home);
    setVal('teWork', tenant.work);
    setVal('teEmailPersonal', tenant.emailPersonal);
    setVal('teEmailWork', tenant.emailWork);
    setVal('teHobbies', tenant.hobbies);
    setVal('teSports', tenant.sports);

    // page 2 (spouse data)
    setVal('teSpouseTitle', tenant.spouseTitle);
    setVal('teSpouseLast', tenant.spouseLast);
    setVal('teSpouseFirst', tenant.spouseFirst);
    setVal('teSpouseMiddle', tenant.spouseMiddle);
    setVal('teSpouseBirth', tenant.spouseBirth);
    setVal('teSpouseGender', tenant.spouseGender);
    setVal('teSpouseCivil', tenant.spouseCivil);
    setVal('teSpouseNationality', tenant.spouseNationality);
    setVal('teSpouseCompany', tenant.spouseCompany);
    setVal('teSpouseProfession', tenant.spouseProfession);
    setVal('teSpouseTIN', tenant.spouseTIN);
    setVal('teSpouseMobile', tenant.spouseMobile);
    setVal('teSpouseHome', tenant.spouseHome);
    setVal('teSpouseWork', tenant.spouseWork);
    setVal('teSpouseEmailPersonal', tenant.spouseEmailPersonal);
    setVal('teSpouseEmailWork', tenant.spouseEmailWork);
    setVal('teSpouseHobbies', tenant.spouseHobbies);
    setVal('teSpouseSports', tenant.spouseSports);

    // page 3
    setVal('teKids', tenant.kids);
    fillKidsTableFromHidden(tenant.kids);
    setVal('teRelatives', tenant.relatives);
    fillRelativesTableFromHidden(tenant.relatives);
    setVal('teHelpers', tenant.helpers);
    fillHelpersTableFromHidden(tenant.helpers);
    setVal('teNeeds', tenant.needs);
    fillNeedsTableFromHidden(tenant.needs);
    setVal('teVehicles', tenant.vehicles);
    fillVehiclesTableFromHidden(tenant.vehicles);
    setVal('teEmergencyList', tenant.emergencyList);
    setVal('teEmergencyName', tenant.emergencyName);
    setVal('teEmergencyRelation', tenant.emergencyRelation);
    setVal('teEmergencyContact', tenant.emergencyContact);
    fillEmergencyTable(tenant.emergencyList, tenant.emergencyName, tenant.emergencyRelation, tenant.emergencyContact);

    // reset pagination and default mode
    currentPage = 1;
    const leaseTypeMode = tenant.leaseType && tenant.leaseType.toLowerCase().includes('short')
      ? 'short'
      : (tenant.leaseType && tenant.leaseType.toLowerCase().includes('long') ? 'long' : ((tenant.contractEnd || '').trim() === '' ? 'short' : 'long'));
    setLeaseType(leaseTypeMode);

    // set title based on add or edit
    document.getElementById('editInfoLabel').textContent = tenant.name ? 'Edit Tenant Information' : 'Add Tenant Information';

    // remember which tenant index we're editing
    editModalIndex = tenantRecords.indexOf(tenant);
    const editModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editInfoModal'));
    editModal.show();
    clearValidation();
    refreshTenantOwnerName();
    refreshTenantUnitSuggestions();
    validateTenantUnitAvailability(false);
  }

  // pagination handlers
  let currentPage = 1;
  let isSubmittingEditForm = false;
  function moveToEditPageStart(){
    const activePage = editInfoModalEl ? editInfoModalEl.querySelector('.edit-page:not(.d-none)') : null;
    const modalBody = editInfoModalEl ? editInfoModalEl.querySelector('.modal-body') : null;
    const modalDialog = editInfoModalEl ? editInfoModalEl.querySelector('.modal-dialog') : null;
    const firstField = activePage ? activePage.querySelector('input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])') : null;

    if(modalBody){
      modalBody.scrollTop = 0;
      modalBody.scrollTo({ top: 0, behavior: 'smooth' });
    }
    if(modalDialog){
      modalDialog.scrollTop = 0;
    }
    if(activePage){
      activePage.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    window.setTimeout(() => {
      if(firstField){
        firstField.focus({ preventScroll: true });
      }
    }, 250);
  }

  function focusFirstInvalidField(){
    const invalidField = editInfoModalEl ? editInfoModalEl.querySelector('.is-invalid') : null;
    if(!invalidField){
      return;
    }

    invalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
    window.setTimeout(() => invalidField.focus({ preventScroll: true }), 250);
  }

  function showPage(page, shouldMoveToStart = false){
    const maxPage = getMaxEditPage();
    const targetPage = Math.min(Math.max(Number(page) || 1, 1), maxPage);
    currentPage = targetPage;

    document.querySelectorAll('.edit-page').forEach(el=> el.classList.add('d-none'));
    const el = document.querySelector('.edit-page[data-page="'+targetPage+'"]');
    if(el) el.classList.remove('d-none');
    // update active page number button
    paginationNumberEls.forEach((btn) => btn.classList.remove('active'));
    const activeBtn = editInfoModalEl
      ? editInfoModalEl.querySelector('.page-num[data-page="'+targetPage+'"]')
      : null;
    if(activeBtn) activeBtn.classList.add('active');
    // update button text based on current page
    const submitBtn = document.getElementById('submitEditBtn');
    if(submitBtn){
      const isFinalStep = targetPage >= maxPage;
      submitBtn.textContent = isSubmittingEditForm ? 'SUBMITTING...' : (isFinalStep ? 'SUBMIT' : 'NEXT');
      submitBtn.disabled = isSubmittingEditForm;
    }
    const backBtn = document.getElementById('backEditBtn');
    if(backBtn){
      backBtn.classList.toggle('d-none', targetPage === 1 || isShortTermLease);
      backBtn.disabled = isSubmittingEditForm;
    }

    if(shouldMoveToStart){
      moveToEditPageStart();
    }
  }

  function setEditSubmitState(isSubmitting){
    isSubmittingEditForm = isSubmitting;
    showPage(currentPage);
  }

  function isValidEmail(value){
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
  }

  function isValidTin(value){
    return /^\d{3}(?:-\d{3}){2,}$/.test((value || '').trim());
  }

  function formatGroupedId(value){
    const digits = (value || '').replace(/\D/g, '');
    const parts = digits.match(/.{1,3}/g) || [];
    return parts.join('-');
  }

  function bindPhoneSanitizers(){
    const ids = ['teMobile','teHome','teWork','teSpouseMobile','teSpouseHome','teSpouseWork'];
    ids.forEach(id => {
      const input = document.querySelector('#editInfoModal #' + id);
      if(!input || input.dataset.phoneSanitized === '1') return;
      input.removeAttribute('maxlength');
      input.removeAttribute('minlength');
      input.removeAttribute('inputmode');
      input.removeAttribute('pattern');
      input.dataset.phoneSanitized = '1';
    });
  }

  function setInvalid(input, invalid, message){
    if(!input) return;
    input.classList.toggle('is-invalid', !!invalid);
    const next = input.nextElementSibling;
    const siblingFeedback = next && next.classList.contains('invalid-feedback') && !next.classList.contains('field-error')
      ? next
      : null;
    const wrappedFeedback = input.parentElement
      ? Array.from(input.parentElement.children).find((element) => {
        return element !== input && element.classList && element.classList.contains('invalid-feedback') && !element.classList.contains('field-error');
      }) || null
      : null;
    const feedbackTarget = siblingFeedback || wrappedFeedback;

    if(feedbackTarget){
      if(invalid && message){
        feedbackTarget.textContent = message;
      }
      return;
    }

    let feedback = null;
    if(next && next.classList.contains('field-error')) feedback = next;
    if(invalid){
      if(!feedback){
        feedback = document.createElement('div');
        feedback.className = 'invalid-feedback d-block field-error';
        input.insertAdjacentElement('afterend', feedback);
      }
      feedback.textContent = message || 'Invalid input.';
      return;
    }
    if(feedback) feedback.remove();
  }

  function validatePage1(isSubmit){
    let isValid = true;
    const page1 = document.querySelector('.edit-page[data-page="1"]');
    if(!page1){
      return true;
    }

    const inputs = page1.querySelectorAll('input[required], select[required], textarea[required]');
    inputs.forEach(input => {
      const shouldCheckRequired = input.id === 'teParking'
        ? !!isSubmit
        : (!!isSubmit || input.dataset.touched === '1');
      const empty = input.value.trim() === '';
      const invalid = shouldCheckRequired && empty;
      setInvalid(input, invalid, 'This field is required.');
      if(invalid) isValid = false;
    });

    const birth = page1.querySelector('#teBirth');
    if(birth && birth.value){
      const today = new Date().toISOString().split('T')[0];
      const badBirth = birth.value > today;
      setInvalid(birth, badBirth, 'Birthdate cannot be in the future.');
      if(badBirth) isValid = false;
    }

    const contractStart = page1.querySelector('#teContractStart');
    const contractEnd = page1.querySelector('#teContractEnd');
    if(!isShortTermLease && contractStart && contractEnd && contractStart.value && contractEnd.value){
      const badRange = contractEnd.value < contractStart.value;
      setInvalid(contractStart, badRange, 'Contract end must be on or after contract start.');
      setInvalid(contractEnd, badRange, 'Contract end must be on or after contract start.');
      if(badRange) isValid = false;
    }

    if(!validateTenantUnitAvailability(!!isSubmit)){
      isValid = false;
    }

    if(!isShortTermLease){
      const tin = page1.querySelector('#teTIN');
      if(tin){
        const badTin = tin.value.trim() !== '' && !isValidTin(tin.value);
        setInvalid(tin, badTin, 'TIN must use 3-digit groups separated by dashes.');
        if(badTin) isValid = false;
      }

      const acr = page1.querySelector('#teACR');
      if(acr){
        const badAcr = acr.value.trim() !== '' && !isValidTin(acr.value);
        setInvalid(acr, badAcr, 'ACR must use 3-digit groups separated by dashes.');
        if(badAcr) isValid = false;
      }

      const emailPersonal = page1.querySelector('#teEmailPersonal');
      if(emailPersonal){
        const badEmail = emailPersonal.value.trim() !== '' && !isValidEmail(emailPersonal.value.trim());
        setInvalid(emailPersonal, badEmail, 'Enter a valid email address.');
        if(badEmail) isValid = false;
      }

      const emailWork = page1.querySelector('#teEmailWork');
      if(emailWork){
        const badEmail = emailWork.value.trim() !== '' && !isValidEmail(emailWork.value.trim());
        setInvalid(emailWork, badEmail, 'Enter a valid email address.');
        if(badEmail) isValid = false;
      }
    }

    return isValid;
  }

  function validatePage2(isSubmit){
    if(isShortTermLease){
      return true;
    }

    let isValid = true;
    const page2 = document.querySelector('.edit-page[data-page="2"]');
    if(!page2) return true;

    const spBirth = page2.querySelector('#teSpouseBirth');
    if(spBirth && spBirth.value){
      const today = new Date().toISOString().split('T')[0];
      const badBirth = spBirth.value > today;
      setInvalid(spBirth, badBirth, 'Birthdate cannot be in the future.');
      if(badBirth) isValid = false;
    }

    const spTIN = page2.querySelector('#teSpouseTIN');
    if(spTIN){
      const badTin = spTIN.value.trim() !== '' && !isValidTin(spTIN.value);
      setInvalid(spTIN, badTin, 'TIN must use 3-digit groups separated by dashes.');
      if(badTin) isValid = false;
    }

    const spEmailPersonal = page2.querySelector('#teSpouseEmailPersonal');
    if(spEmailPersonal){
      const badEmail = spEmailPersonal.value.trim() !== '' && !isValidEmail(spEmailPersonal.value.trim());
      setInvalid(spEmailPersonal, badEmail, 'Enter a valid email address.');
      if(badEmail) isValid = false;
    }

    const spEmailWork = page2.querySelector('#teSpouseEmailWork');
    if(spEmailWork){
      const badEmail = spEmailWork.value.trim() !== '' && !isValidEmail(spEmailWork.value.trim());
      setInvalid(spEmailWork, badEmail, 'Enter a valid email address.');
      if(badEmail) isValid = false;
    }

    return isValid;
  }

  function validateAllRequired(){
    if(isShortTermLease){
      return validatePage1(true);
    }

    let isValid = true;
    const editModalEl = document.getElementById('editInfoModal');
    const inputs = editModalEl.querySelectorAll('input[required], select[required], textarea[required]');
    inputs.forEach(input => {
      if(input.value.trim() === ''){
        setInvalid(input, true, 'This field is required.');
        isValid = false;
      } else {
        setInvalid(input, false);
      }
    });
    return isValid && validatePage1(true) && validatePage2(true);
  }

  function clearValidation(){
    bindPhoneSanitizers();
    const inputs = document.querySelectorAll('#editInfoModal .edit-page[data-page="1"] input, #editInfoModal .edit-page[data-page="1"] select, #editInfoModal .edit-page[data-page="2"] input, #editInfoModal .edit-page[data-page="2"] select, #editInfoModal input[required], #editInfoModal select[required], #editInfoModal textarea[required]');
    inputs.forEach(input => {
      input.classList.remove('is-invalid');
      input.dataset.touched = '0';
      const next = input.nextElementSibling;
      if(next && next.classList.contains('field-error')) next.remove();
      if(input.dataset.validationBound === '1') return;
      input.addEventListener('input', function(){
        if((this.value || '').trim() !== '') this.dataset.touched = '1';
        if(currentPage === 1){
          validatePage1(false);
          return;
        }
        if(currentPage === 2){
          validatePage2(false);
          return;
        }
        if(this.value.trim() !== '') this.classList.remove('is-invalid');
      });
      input.addEventListener('blur', function(){
        this.dataset.touched = '1';
        if(currentPage === 1) validatePage1(false);
        if(currentPage === 2) validatePage2(false);
      });
      input.dataset.validationBound = '1';
    });

    ['teTIN', 'teACR', 'teSpouseTIN'].forEach(id => {
      const input = document.querySelector('#editInfoModal #' + id);
      if(!input || input.dataset.idFormatBound === '1') return;
      input.addEventListener('input', function(){
        const formatted = formatGroupedId(this.value);
        if(this.value !== formatted) this.value = formatted;
        this.dataset.touched = '1';
        if(currentPage === 1) validatePage1(false);
        if(currentPage === 2) validatePage2(false);
      });
      input.dataset.idFormatBound = '1';
    });

    if(tenantTowerInput && tenantTowerInput.dataset.unitSuggestionBound !== '1'){
      tenantTowerInput.addEventListener('change', function(){
        if(tenantUnitInput){
          tenantUnitInput.dataset.touched = tenantUnitInput.value.trim() !== '' ? '1' : tenantUnitInput.dataset.touched || '0';
        }
        refreshTenantOwnerName();
        refreshTenantUnitSuggestions();
        validateTenantUnitAvailability(false);
        if(currentPage === 1){
          validatePage1(false);
        }
      });
      tenantTowerInput.dataset.unitSuggestionBound = '1';
    }

    if(tenantUnitInput && tenantUnitInput.dataset.unitSuggestionBound !== '1'){
      tenantUnitInput.addEventListener('input', function(){
        refreshTenantOwnerName();
        refreshTenantUnitSuggestions();
        validateTenantUnitAvailability(true);
      });
      tenantUnitInput.addEventListener('focus', function(){
        refreshTenantOwnerName();
        refreshTenantUnitSuggestions();
      });
      tenantUnitInput.addEventListener('change', function(){
        this.dataset.touched = '1';
        refreshTenantOwnerName();
        refreshTenantUnitSuggestions();
        validateTenantUnitAvailability(true);
      });
      tenantUnitInput.addEventListener('blur', function(){
        this.dataset.touched = '1';
        refreshTenantOwnerName();
        window.setTimeout(hideTenantUnitSuggestions, 150);
        validateTenantUnitAvailability(false);
      });
      tenantUnitInput.dataset.unitSuggestionBound = '1';
    }

    if(tenantUnitSuggestionsMenu && tenantUnitSuggestionsMenu.dataset.bound !== '1'){
      tenantUnitSuggestionsMenu.addEventListener('mousedown', function(event){
        const button = event.target.closest('[data-unit-value]');
        if(!button || !tenantUnitInput){
          return;
        }

        tenantUnitInput.value = button.dataset.unitValue || '';
        tenantUnitInput.dataset.touched = '1';
        refreshTenantOwnerName();
        hideTenantUnitSuggestions();
        validateTenantUnitAvailability(true);
      });
      tenantUnitSuggestionsMenu.dataset.bound = '1';
    }
  }

  if(shortTermLeaseCheckbox && longTermLeaseCheckbox){
    shortTermLeaseCheckbox.addEventListener('change', function(){
      if(shortTermLeaseCheckbox.checked){
        setLeaseType('short');
        return;
      }

      if(!longTermLeaseCheckbox.checked){
        setLeaseType('long');
      } else {
        applyLeaseTypeMode();
      }
    });

    longTermLeaseCheckbox.addEventListener('change', function(){
      if(longTermLeaseCheckbox.checked){
        setLeaseType('long');
        return;
      }

      if(!shortTermLeaseCheckbox.checked){
        setLeaseType('short');
      } else {
        applyLeaseTypeMode();
      }
    });
  }

  // page numbers are display-only (not clickable)
  // they only show current progress and are updated by showPage()
  const backBtn = document.getElementById('backEditBtn');
  if(backBtn){
    backBtn.addEventListener('click', function(){
      if(currentPage > 1){
        currentPage--;
        showPage(currentPage, true);
      }
    });
  }


  // submit edits: collect all fields and update tenantRecords array (demo)
  let editModalIndex = -1;
  const submitEditBtn = document.getElementById('submitEditBtn');
  if(submitEditBtn){
    submitEditBtn.addEventListener('click', async function(){
      if(isSubmittingEditForm){
        return;
      }
      // on pages before the final step, navigate to next page
      const maxPage = getMaxEditPage();
      if(currentPage < maxPage){
        if(currentPage === 1 && !validatePage1(true)){
          focusFirstInvalidField();
          return;
        }
        if(currentPage === 2 && !validatePage2(true)){
          focusFirstInvalidField();
          return;
        }
        currentPage++;
        showPage(currentPage, true);
        return;
      }

      // on final step, submit the form
      if(!validateAllRequired()){
        focusFirstInvalidField();
        return;
      }

      syncKidsTableToHidden();
      syncRelativesTableToHidden();
      syncHelpersTableToHidden();
      syncNeedsTableToHidden();
      syncVehiclesTableToHidden();
      syncEmergencyTable();

      // collect values
      const editModalEl = document.getElementById('editInfoModal');
      const get = id=> {
        const el = editModalEl.querySelector('#' + id);
        return el ? el.value : '';
      };
      const updated = {
        tower: get('teTower'),
        unit: get('teUnit'),
        parking: get('teParking'),
        contractStart: get('teContractStart'),
        contractEnd: get('teContractEnd'),
        leaseType: getSelectedLeaseType(),
        name: [get('teTitle'), get('teFirst'), get('teMiddle'), get('teLast')].filter(Boolean).join(' '),
        date: new Date().toISOString().split('T')[0], // today's date
        title: get('teTitle'),
        last: get('teLast'),
        first: get('teFirst'),
        middle: get('teMiddle'),
        birth: get('teBirth'),
        gender: get('teGender'),
        civil: get('teCivil'),
        nationality: get('teNationality'),
        company: get('teCompany'),
        profession: get('teProfession'),
        tin: get('teTIN'),
        acr: get('teACR'),
        permanent: get('tePermanent'),
        mailing: get('teMailing'),
        mobile: get('teMobile'),
        home: get('teHome'),
        work: get('teWork'),
        emailPersonal: get('teEmailPersonal'),
        emailWork: get('teEmailWork'),
        hobbies: get('teHobbies'),
        sports: get('teSports'),
        // spouse
        spouseTitle: get('teSpouseTitle'),
        spouseLast: get('teSpouseLast'),
        spouseFirst: get('teSpouseFirst'),
        spouseMiddle: get('teSpouseMiddle'),
        spouseBirth: get('teSpouseBirth'),
        spouseGender: get('teSpouseGender'),
        spouseCivil: get('teSpouseCivil'),
        spouseNationality: get('teSpouseNationality'),
        spouseCompany: get('teSpouseCompany'),
        spouseProfession: get('teSpouseProfession'),
        spouseTIN: get('teSpouseTIN'),
        spouseMobile: get('teSpouseMobile'),
        spouseHome: get('teSpouseHome'),
        spouseWork: get('teSpouseWork'),
        spouseEmailPersonal: get('teSpouseEmailPersonal'),
        spouseEmailWork: get('teSpouseEmailWork'),
        spouseHobbies: get('teSpouseHobbies'),
        spouseSports: get('teSpouseSports'),
        kids: get('teKids'),
        relatives: get('teRelatives'),
        helpers: get('teHelpers'),
        needs: get('teNeeds'),
        vehicles: get('teVehicles')
      };

      // emergency contact
      updated.emergencyName = get('teEmergencyName');
      updated.emergencyRelation = get('teEmergencyRelation');
      updated.emergencyContact = get('teEmergencyContact');
      updated.emergencyList = get('teEmergencyList');
      updated.contact = [updated.emergencyName, updated.emergencyRelation, updated.emergencyContact].filter(Boolean).join(' | ');
      setEditSubmitState(true);
      try{
        const existingTenant = editModalIndex >= 0 ? tenantRecords[editModalIndex] : null;
        const url = existingTenant && existingTenant.id
          ? '/api/tenants/' + encodeURIComponent(existingTenant.id)
          : '/api/tenants';
        const method = existingTenant && existingTenant.id ? 'PUT' : 'POST';
        const savedTenant = await requestJson(url, {
          method,
          body: JSON.stringify(updated)
        });

        if(editModalIndex >= 0 && tenantRecords[editModalIndex]){
          tenantRecords[editModalIndex] = savedTenant;
        } else {
          tenantRecords.push(savedTenant);
        }

        applyFilters();
        const editModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editInfoModal'));
        editModal.hide();
      } catch(error){
        console.error(error);
        alert('Unable to save tenant record to the database.');
      } finally {
        setEditSubmitState(false);
      }
    });
  }

});
