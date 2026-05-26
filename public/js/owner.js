document.addEventListener('DOMContentLoaded', function(){
  const ownerList = document.getElementById('ownerList');
  const ownerRecords = [];
  const availableUnits = [];
  const csrfToken = document.querySelector('#editOwnerForm input[name="_token"]')?.value || '';
  const editInfoModalEl = document.getElementById('editInfoModal');
  const ownerTowerInput = getEditModalField('owTower');
  const ownerUnitInput = getEditModalField('owUnit');
  const ownerHistoricalOwnerInput = getEditModalField('owHistoricalOwner');
  const ownerUnitUseInput = getEditModalField('owUnitUse');
  const ownerUnitSuggestionsMenu = getEditModalField('ownerUnitSuggestionsMenu');
  const ownerPaginationSummary = document.getElementById('ownerPaginationSummary');
  const ownerPagination = document.getElementById('ownerPagination');
  const ownerPageSize = 10;
  let ownerCurrentPage = 1;
  let ownerPages = [];

  function getEditModalField(id){
    return editInfoModalEl ? editInfoModalEl.querySelector('#' + id) : null;
  }

  function openPrintWindow(ownerId, owner){
    const params = new URLSearchParams();
    Object.entries(owner || {}).forEach(([key, value]) => {
      if(value === undefined || value === null || value === ''){
        return;
      }
      params.set(key, String(value));
    });
    const query = params.toString();
    const url = '/owner/print/' + encodeURIComponent(ownerId) + (query ? '?' + query : '');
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

  async function loadOwners(){
    try{
      const data = await requestJson('/api/owners');
      ownerRecords.splice(0, ownerRecords.length, ...(Array.isArray(data) ? data : []));
      applyFilters();
    } catch(error){
      console.error(error);
      alert('Unable to load owner records from the database.');
    }
  }

  async function loadUnits(){
    try{
      const data = await requestJson('/api/units');
      availableUnits.splice(0, availableUnits.length, ...(Array.isArray(data) ? data : []));
      refreshOwnerUnitSuggestions();
    } catch(error){
      console.error(error);
    }
  }

  function normalizeValue(value){
    return String(value || '').trim().toLowerCase();
  }

  function getOwnerCurrentUnitKey(){
    if(editModalIndex < 0 || !ownerRecords[editModalIndex]){
      return '';
    }

    const currentOwner = ownerRecords[editModalIndex];

    return `${normalizeValue(currentOwner.tower)}|${normalizeValue(currentOwner.unit)}`;
  }

  function getOwnerMatchedUnit(){
    if(!ownerTowerInput || !ownerUnitInput){
      return null;
    }

    const tower = normalizeValue(ownerTowerInput.value);
    const unit = normalizeValue(ownerUnitInput.value);
    if(tower === '' || unit === ''){
      return null;
    }

    return availableUnits.find((entry) => {
      return normalizeValue(entry.tower) === tower
        && normalizeValue(entry.unitNo) === unit;
    }) || null;
  }

  function isOwnerUnitOccupied(entry){
    if(!entry){
      return false;
    }

    return ['occupied', 'owner occupied', 'tenant occupied'].includes(normalizeValue(entry.status));
  }

  function updateOwnerUnitUseAvailability(){
    if(!ownerUnitUseInput){
      return;
    }

    const isHistoricalOwner = !!(ownerHistoricalOwnerInput && ownerHistoricalOwnerInput.checked);
    ownerUnitUseInput.disabled = isHistoricalOwner;

    if(isHistoricalOwner){
      ownerUnitUseInput.value = 'for_rent';
      return;
    }

    if(!ownerUnitUseInput.value){
      ownerUnitUseInput.value = 'owner_occupied';
    }
  }

  function hideOwnerUnitSuggestions(){
    if(!ownerUnitSuggestionsMenu){
      return;
    }

    ownerUnitSuggestionsMenu.classList.add('d-none');
    ownerUnitSuggestionsMenu.innerHTML = '';
  }

  function refreshOwnerUnitSuggestions(){
    if(!ownerUnitSuggestionsMenu || !ownerUnitInput){
      return;
    }

    const tower = normalizeValue(ownerTowerInput ? ownerTowerInput.value : '');
    const search = normalizeValue(ownerUnitInput.value);

    if(tower === ''){
      hideOwnerUnitSuggestions();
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
      hideOwnerUnitSuggestions();
      return;
    }

    ownerUnitSuggestionsMenu.innerHTML = filteredUnits
      .map((entry) => {
        const statusLabel = entry.status || 'Vacant';
        const statusClass = isOwnerUnitOccupied(entry) ? 'text-bg-success' : statusLabel === 'Under Maintenance' ? 'text-bg-info' : 'text-bg-warning';
        return `<button type="button" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between gap-3" data-unit-value="${String(entry.unitNo).replace(/"/g, '&quot;')}"><span>${entry.unitNo}</span><span class="badge ${statusClass}">${statusLabel}</span></button>`;
      })
      .join('');
    ownerUnitSuggestionsMenu.scrollTop = 0;
    ownerUnitSuggestionsMenu.classList.remove('d-none');
  }

  function validateOwnerUnitAvailability(shouldAlert){
    if(!ownerUnitInput){
      return true;
    }

    const tower = normalizeValue(ownerTowerInput ? ownerTowerInput.value : '');
    const unit = normalizeValue(ownerUnitInput.value);
    const matchedUnit = getOwnerMatchedUnit();
    const isOccupied = isOwnerUnitOccupied(matchedUnit);
    const hasTypedUnit = tower !== '' && unit !== '';
    const isCompleteUnitSearch = unit.length >= 3;
    const unitDoesNotExist = hasTypedUnit && isCompleteUnitSearch && !matchedUnit;
    const selectedKey = matchedUnit
      ? `${normalizeValue(matchedUnit.tower)}|${normalizeValue(matchedUnit.unitNo)}`
      : '';
    const currentKey = getOwnerCurrentUnitKey();
    const conflictsWithAnotherRecord = isOccupied && selectedKey !== '' && selectedKey !== currentKey;
    const hasUnitConflict = unitDoesNotExist || conflictsWithAnotherRecord;
    const message = unitDoesNotExist ? 'This unit does not exist.' : 'This unit is occupied.';

    setInvalid(ownerUnitInput, hasUnitConflict, hasUnitConflict ? message : '');

    const alertKey = unitDoesNotExist ? `missing|${tower}|${unit}` : selectedKey;
    if(hasUnitConflict && shouldAlert){
      ownerUnitInput.dataset.occupiedAlertShown = alertKey;
    }

    if(!hasUnitConflict){
      ownerUnitInput.dataset.occupiedAlertShown = '';
    }

    return !hasUnitConflict;
  }

  function getResidentStatus(item){
    if(item.isHistoricalOwner){
      return 'Inactive';
    }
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

  function getOwnerPages(entries){
    const pages = [];
    for (let i = 0; i < entries.length; i += ownerPageSize) {
      pages.push(entries.slice(i, i + ownerPageSize));
    }
    return pages;
  }

  function renderOwnerPagination(pages, totalItems){
    const totalPages = pages.length;

    if (ownerPaginationSummary){
      if (totalItems === 0) {
        ownerPaginationSummary.textContent = 'Showing 0 owners';
      } else {
        const currentPageEntries = pages[ownerCurrentPage - 1] || [];
        const firstIndex = (ownerCurrentPage - 1) * ownerPageSize + 1;
        const lastIndex = firstIndex + currentPageEntries.length - 1;
        ownerPaginationSummary.textContent = `Showing ${firstIndex}-${lastIndex} of ${totalItems} owners`;
      }
    }

    if (!ownerPagination) {
      return;
    }

    ownerPagination.innerHTML = '';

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
        ownerPagination.appendChild(li);
        return;
      }

      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'page-link';
      button.setAttribute('aria-label', type === 'arrow' ? label : `Page ${label}`);
      button.textContent = label;
      button.disabled = disabled;
      button.addEventListener('click', function(){
        if (disabled || page === ownerCurrentPage) {
          return;
        }

        ownerCurrentPage = page;
        renderOwnerPage(pages, totalItems);
      });

      li.appendChild(button);
      ownerPagination.appendChild(li);
    };

    appendPageItem('‹', ownerCurrentPage - 1, ownerCurrentPage === 1, false, 'arrow');

    for (let page = 1; page <= totalPages; page++) {
      appendPageItem(String(page), page, false, page === ownerCurrentPage);
    }

    appendPageItem('›', ownerCurrentPage + 1, ownerCurrentPage === totalPages, false, 'arrow');
  }

  function renderOwnerPage(pages, totalItems){
    renderList(pages[ownerCurrentPage - 1] || []);
    renderOwnerPagination(pages, totalItems);
  }
  // render list from an array of entries where each item has {item, index}
  function renderList(entries){
    ownerList.innerHTML='';
    if(!entries.length){
      const emptyRow = document.createElement('tr');
      emptyRow.innerHTML = `
        <td colspan="4" class="text-center text-muted py-4">No owners found.</td>
      `;
      ownerList.appendChild(emptyRow);
      return;
    }
    entries.forEach(({item, index})=>{
      const row = document.createElement('tr');
      row.innerHTML = `
        <td class="fw-semibold">${item.name}</td>
        <td class="text-center">${item.tower || ''}</td>
        <td class="text-center">${item.unit}</td>
        <td class="text-center">${renderStatusBadge(getResidentStatus(item))}</td>
        <td class="text-center owner-actions">
          <button class="btn btn-sm btn-outline-primary view-btn" data-idx="${index}" title="View"><i class="bi bi-eye"></i></button>
          <button class="btn btn-sm btn-outline-secondary edit-btn" data-idx="${index}" title="Edit"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-outline-danger delete-btn" data-idx="${index}" title="Delete"><i class="bi bi-trash"></i></button>
        </td>
      `;
      ownerList.appendChild(row);
    });
  }

  // apply current filters (search, tower, sort) and render
  function applyFilters(){
    const q = (document.getElementById('ownerSearch').value||'').toLowerCase().trim();
    const tower = document.getElementById('towerFilter') ? document.getElementById('towerFilter').value : 'all';
    const sort = document.getElementById('sortOrder') ? document.getElementById('sortOrder').value : 'newest';

    let filtered = ownerRecords.map((it, idx)=> ({item: it, index: idx}));
    if(tower && tower !== 'all') filtered = filtered.filter(e=> e.item.tower === tower);
    if(q) filtered = filtered.filter(e=> (e.item.name||'').toLowerCase().includes(q) || (e.item.unit||'').toLowerCase().includes(q));
    filtered.sort((a,b)=>{
      const da = new Date(a.item.date).getTime() || 0;
      const db = new Date(b.item.date).getTime() || 0;
      return sort === 'oldest' ? da - db : db - da;
    });
    ownerPages = getOwnerPages(filtered);
    ownerCurrentPage = Math.min(Math.max(ownerCurrentPage, 1), ownerPages.length || 1);
    renderOwnerPage(ownerPages, filtered.length);
  }

  // initial render using filters (no search)
  applyFilters();
  loadOwners();
  loadUnits();

  ownerList.addEventListener('click', function(e){
    const viewBtn = e.target.closest('.view-btn');
    const editBtn = e.target.closest('.edit-btn');
    const deleteBtn = e.target.closest('.delete-btn');
    
    if(viewBtn){
      const idx = viewBtn.dataset.idx;
      const owner = ownerRecords[idx];
      // populate modal fields
      document.getElementById('owTower').textContent = owner.tower || '-';
      document.getElementById('owUnit').textContent = owner.unit || '-';
      document.getElementById('owName').textContent = owner.name || '-';
      document.getElementById('owCurrentTenant').textContent = owner.currentTenantName || '-';
      document.getElementById('owTIN').textContent = owner.tin || '-';
      document.getElementById('owACR').textContent = owner.acr || '-';
      document.getElementById('owSpouse').textContent = owner.spouse || '-';
      document.getElementById('owKids').textContent = owner.kids || '-';
      document.getElementById('owContact').textContent = owner.contact || '-';
      document.getElementById('owRelatives').textContent = owner.relatives || '-';
      document.getElementById('owHelpers').textContent = owner.helpers || '-';
      document.getElementById('owNeeds').textContent = owner.needs || '-';
      document.getElementById('owVehicles').textContent = owner.vehicles || '-';

      const modalEl = document.getElementById('viewInfoModal');
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
      const printBtn = document.getElementById('printBtn');
      printBtn.onclick = function(){
        const ownerId = ownerRecords[idx].id || idx;
        openPrintWindow(ownerId, ownerRecords[idx]);
      };
    } else if(editBtn){
      const idx = editBtn.dataset.idx;
      const owner = ownerRecords[idx];
      openEditModalWith(owner);
    } else if(deleteBtn){
      const idx = deleteBtn.dataset.idx;
      if(confirm('Are you sure you want to delete this owner record?')){
        const owner = ownerRecords[idx];
        if(!owner || !owner.id){
          ownerRecords.splice(idx, 1);
          applyFilters();
          return;
        }
        requestJson('/api/owners/' + encodeURIComponent(owner.id), {
          method: 'DELETE'
        }).then(() => {
          ownerRecords.splice(idx, 1);
          applyFilters();
        }).catch(error => {
          console.error(error);
          alert('Unable to delete owner record.');
        });
      }
    }
  });

  const searchInput = document.getElementById('ownerSearch');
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

  document.getElementById('addOwnerBtn').addEventListener('click', function(){ openEditModalWith({}); });

  if(ownerHistoricalOwnerInput){
    ownerHistoricalOwnerInput.addEventListener('change', function(){
      updateOwnerUnitUseAvailability();
    });
  }

  // Documents modal filtering and view toggle
  const docsContainer = document.getElementById('docsContainer');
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
    const hidden = getEditModalField('owKids');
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
    const hidden = getEditModalField('owRelatives');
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
    const hidden = getEditModalField('owHelpers');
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
    const hidden = getEditModalField('owNeeds');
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
    const hidden = getEditModalField('owVehicles');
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
    row.querySelector('.owEmergencyName').value = data[0] || '';
    row.querySelector('.owEmergencyRelation').value = data[1] || '';
    row.querySelector('.owEmergencyContact').value = data[2] || '';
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
    const listHidden = getEditModalField('owEmergencyList');
    const nameHidden = getEditModalField('owEmergencyName');
    const relationHidden = getEditModalField('owEmergencyRelation');
    const contactHidden = getEditModalField('owEmergencyContact');
    if(!emergencyTableBody) return;
    const rows = Array.from(emergencyTableBody.querySelectorAll('tr'))
      .map(row => ([
        row.querySelector('.owEmergencyName').value.trim(),
        row.querySelector('.owEmergencyRelation').value.trim(),
        row.querySelector('.owEmergencyContact').value.trim()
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

  // Edit modal flow
  function openEditModalWith(owner){
    // fill inputs inside the edit modal (scoped) and guard against missing elements
    const editModalEl = document.getElementById('editInfoModal');
    function setVal(id, value){
      const el = editModalEl.querySelector('#' + id);
      if(!el){ console.warn('edit modal missing element', id); return; }
      if(el.tagName === 'INPUT' && el.type === 'checkbox'){
        el.checked = !!value;
      } else if(el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT'){
        el.value = value || '';
      } else {
        el.textContent = value || '';
      }
    }

    // page 1
    setVal('owTower', owner.tower);
    setVal('owUnit', owner.unit);
    setVal('owParking', owner.parking);
    setVal('owHistoricalOwner', owner.isHistoricalOwner);
    setVal('owUnitUse', owner.unitUse || 'owner_occupied');
    setVal('owTitle', owner.title);
    setVal('owLast', owner.last || owner.name);
    setVal('owFirst', owner.first);
    setVal('owMiddle', owner.middle);
    setVal('owBirth', owner.birth);
    setVal('owGender', owner.gender);
    setVal('owCivil', owner.civil);
    setVal('owNationality', owner.nationality);
    setVal('owCompany', owner.company);
    setVal('owProfession', owner.profession);
    setVal('owTIN', owner.tin);
    setVal('owACR', owner.acr);

    // page 1 (continued): addresses/contacts
    setVal('owPermanent', owner.permanent);
    setVal('owMailing', owner.mailing);
    setVal('owMobile', owner.mobile);
    setVal('owHome', owner.home);
    setVal('owWork', owner.work);
    setVal('owEmailPersonal', owner.emailPersonal);
    setVal('owEmailWork', owner.emailWork);
    setVal('owHobbies', owner.hobbies);
    setVal('owSports', owner.sports);

    // page 2 (spouse data)
    setVal('owSpTitle', owner.spouseTitle);
    setVal('owSpLast', owner.spouseLast);
    setVal('owSpFirst', owner.spouseFirst);
    setVal('owSpMiddle', owner.spouseMiddle);
    setVal('owSpBirth', owner.spouseBirth);
    setVal('owSpGender', owner.spouseGender);
    setVal('owSpCivil', owner.spouseCivil);
    setVal('owSpNationality', owner.spouseNationality);
    setVal('owSpCompany', owner.spouseCompany);
    setVal('owSpProfession', owner.spouseProfession);
    setVal('owSpTIN', owner.spouseTIN);
    setVal('owSpMobile', owner.spouseMobile);
    setVal('owSpHome', owner.spouseHome);
    setVal('owSpWork', owner.spouseWork);
    setVal('owSpEmailPersonal', owner.spouseEmailPersonal);
    setVal('owSpEmailWork', owner.spouseEmailWork);
    setVal('owSpHobbies', owner.spouseHobbies);
    setVal('owSpSports', owner.spouseSports);

    // page 3
    setVal('owKids', owner.kids);
    fillKidsTableFromHidden(owner.kids);
    setVal('owRelatives', owner.relatives);
    fillRelativesTableFromHidden(owner.relatives);
    setVal('owHelpers', owner.helpers);
    fillHelpersTableFromHidden(owner.helpers);
    setVal('owNeeds', owner.needs);
    fillNeedsTableFromHidden(owner.needs);
    setVal('owVehicles', owner.vehicles);
    fillVehiclesTableFromHidden(owner.vehicles);
    setVal('owEmergencyList', owner.emergencyList);
    setVal('owEmergencyName', owner.emergencyName);
    setVal('owEmergencyRelation', owner.emergencyRelation);
    setVal('owEmergencyContact', owner.emergencyContact);
    fillEmergencyTable(owner.emergencyList, owner.emergencyName, owner.emergencyRelation, owner.emergencyContact);

    // reset pagination
    currentPage = 1; showPage(currentPage);

    // set title based on add or edit
    document.getElementById('editInfoLabel').textContent = owner.name ? 'Edit Owner Information' : 'Add Owner Information';

    // remember which owner index we're editing
    editModalIndex = ownerRecords.indexOf(owner);
    const editModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editInfoModal'));
    editModal.show();
    clearValidation();
    updateOwnerUnitUseAvailability();
    refreshOwnerUnitSuggestions();
    validateOwnerUnitAvailability(false);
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
    document.querySelectorAll('.edit-page').forEach(el=> el.classList.add('d-none'));
    const el = document.querySelector('.edit-page[data-page="'+page+'"]');
    if(el) el.classList.remove('d-none');
    // update active page number button
    document.querySelectorAll('.page-num').forEach(btn=> btn.classList.remove('active'));
    const activeBtn = document.querySelector('.page-num[data-page="'+page+'"]');
    if(activeBtn) activeBtn.classList.add('active');
    // update button text based on current page
    const submitBtn = document.getElementById('submitEditBtn');
    if(submitBtn){
      submitBtn.textContent = isSubmittingEditForm ? 'SUBMITTING...' : (page === 3 ? 'SUBMIT' : 'NEXT');
      submitBtn.disabled = isSubmittingEditForm;
    }
    const backBtn = document.getElementById('backEditBtn');
    if(backBtn){
      backBtn.classList.toggle('d-none', page === 1);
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
    const ids = ['owMobile','owHome','owWork','owSpMobile','owSpHome','owSpWork'];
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
    const inputs = page1.querySelectorAll('input[required], select[required], textarea[required]');
    inputs.forEach(input => {
      const shouldCheckRequired = input.id === 'owParking'
        ? !!isSubmit
        : (!!isSubmit || input.dataset.touched === '1');
      const empty = input.value.trim() === '';
      const invalid = shouldCheckRequired && empty;
      setInvalid(input, invalid, 'This field is required.');
      if(invalid) isValid = false;
    });

    const birth = page1.querySelector('#owBirth');
    if(birth && birth.value){
      const today = new Date().toISOString().split('T')[0];
      const badBirth = birth.value > today;
      setInvalid(birth, badBirth, 'Birthdate cannot be in the future.');
      if(badBirth) isValid = false;
    }

    const tin = page1.querySelector('#owTIN');
    if(tin){
      const badTin = tin.value.trim() !== '' && !isValidTin(tin.value);
      setInvalid(tin, badTin, 'TIN must use 3-digit groups separated by dashes.');
      if(badTin) isValid = false;
    }

    const acr = page1.querySelector('#owACR');
    if(acr){
      const badAcr = acr.value.trim() !== '' && !isValidTin(acr.value);
      setInvalid(acr, badAcr, 'ACR must use 3-digit groups separated by dashes.');
      if(badAcr) isValid = false;
    }

    if(!validateOwnerUnitAvailability(!!isSubmit)){
      isValid = false;
    }

    const emailPersonal = page1.querySelector('#owEmailPersonal');
    if(emailPersonal){
      const badEmail = emailPersonal.value.trim() !== '' && !isValidEmail(emailPersonal.value.trim());
      setInvalid(emailPersonal, badEmail, 'Enter a valid email address.');
      if(badEmail) isValid = false;
    }

    const emailWork = page1.querySelector('#owEmailWork');
    if(emailWork){
      const badEmail = emailWork.value.trim() !== '' && !isValidEmail(emailWork.value.trim());
      setInvalid(emailWork, badEmail, 'Enter a valid email address.');
      if(badEmail) isValid = false;
    }

    return isValid;
  }

  function validatePage2(isSubmit){
    let isValid = true;
    const page2 = document.querySelector('.edit-page[data-page="2"]');
    if(!page2) return true;

    const spBirth = page2.querySelector('#owSpBirth');
    if(spBirth && spBirth.value){
      const today = new Date().toISOString().split('T')[0];
      const badBirth = spBirth.value > today;
      setInvalid(spBirth, badBirth, 'Birthdate cannot be in the future.');
      if(badBirth) isValid = false;
    }

    const spTIN = page2.querySelector('#owSpTIN');
    if(spTIN){
      const badTin = spTIN.value.trim() !== '' && !isValidTin(spTIN.value);
      setInvalid(spTIN, badTin, 'TIN must use 3-digit groups separated by dashes.');
      if(badTin) isValid = false;
    }

    const spEmailPersonal = page2.querySelector('#owSpEmailPersonal');
    if(spEmailPersonal){
      const badEmail = spEmailPersonal.value.trim() !== '' && !isValidEmail(spEmailPersonal.value.trim());
      setInvalid(spEmailPersonal, badEmail, 'Enter a valid email address.');
      if(badEmail) isValid = false;
    }

    const spEmailWork = page2.querySelector('#owSpEmailWork');
    if(spEmailWork){
      const badEmail = spEmailWork.value.trim() !== '' && !isValidEmail(spEmailWork.value.trim());
      setInvalid(spEmailWork, badEmail, 'Enter a valid email address.');
      if(badEmail) isValid = false;
    }

    return isValid;
  }

  function validateAllRequired(){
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

    ['owTIN', 'owACR', 'owSpTIN'].forEach(id => {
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

    if(ownerTowerInput && ownerTowerInput.dataset.unitSuggestionBound !== '1'){
      ownerTowerInput.addEventListener('change', function(){
        if(ownerUnitInput){
          ownerUnitInput.dataset.touched = ownerUnitInput.value.trim() !== '' ? '1' : ownerUnitInput.dataset.touched || '0';
        }
        refreshOwnerUnitSuggestions();
        validateOwnerUnitAvailability(false);
        if(currentPage === 1){
          validatePage1(false);
        }
      });
      ownerTowerInput.dataset.unitSuggestionBound = '1';
    }

    if(ownerUnitInput && ownerUnitInput.dataset.unitSuggestionBound !== '1'){
      ownerUnitInput.addEventListener('input', function(){
        refreshOwnerUnitSuggestions();
        validateOwnerUnitAvailability(true);
      });
      ownerUnitInput.addEventListener('focus', function(){
        refreshOwnerUnitSuggestions();
      });
      ownerUnitInput.addEventListener('change', function(){
        this.dataset.touched = '1';
        refreshOwnerUnitSuggestions();
        validateOwnerUnitAvailability(true);
      });
      ownerUnitInput.addEventListener('blur', function(){
        this.dataset.touched = '1';
        window.setTimeout(hideOwnerUnitSuggestions, 150);
        validateOwnerUnitAvailability(false);
      });
      ownerUnitInput.dataset.unitSuggestionBound = '1';
    }

    if(ownerUnitSuggestionsMenu && ownerUnitSuggestionsMenu.dataset.bound !== '1'){
      ownerUnitSuggestionsMenu.addEventListener('mousedown', function(event){
        const button = event.target.closest('[data-unit-value]');
        if(!button || !ownerUnitInput){
          return;
        }

        ownerUnitInput.value = button.dataset.unitValue || '';
        ownerUnitInput.dataset.touched = '1';
        hideOwnerUnitSuggestions();
        validateOwnerUnitAvailability(true);
      });
      ownerUnitSuggestionsMenu.dataset.bound = '1';
    }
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


  // submit edits: collect all fields and update ownerRecords array (demo)
  let editModalIndex = -1;
  const submitEditBtn = document.getElementById('submitEditBtn');
  if(submitEditBtn){
    submitEditBtn.addEventListener('click', async function(){
      if(isSubmittingEditForm){
        return;
      }
    // on pages 1 and 2, navigate to next page
    if(currentPage < 3){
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
    // on page 3, submit the form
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
      if(!el){
        return '';
      }
      if(el.tagName === 'INPUT' && el.type === 'checkbox'){
        return el.checked ? '1' : '0';
      }
      return el.value;
    };
    const updated = {
      tower: get('owTower'),
      unit: get('owUnit'),
      parking: get('owParking'),
      isHistoricalOwner: get('owHistoricalOwner'),
      unitUse: get('owUnitUse') || 'owner_occupied',
      name: [get('owTitle'), get('owFirst'), get('owMiddle'), get('owLast')].filter(Boolean).join(' '),
      date: new Date().toISOString().split('T')[0], // today's date
      title: get('owTitle'),
      last: get('owLast'),
      first: get('owFirst'),
      middle: get('owMiddle'),
      birth: get('owBirth'),
      gender: get('owGender'),
      civil: get('owCivil'),
      nationality: get('owNationality'),
      company: get('owCompany'),
      profession: get('owProfession'),
      tin: get('owTIN'),
      acr: get('owACR'),
      permanent: get('owPermanent'),
      mailing: get('owMailing'),
      mobile: get('owMobile'),
      home: get('owHome'),
      work: get('owWork'),
      emailPersonal: get('owEmailPersonal'),
      emailWork: get('owEmailWork'),
      hobbies: get('owHobbies'),
      sports: get('owSports'),
      // spouse
      spouseTitle: get('owSpTitle'),
      spouseLast: get('owSpLast'),
      spouseFirst: get('owSpFirst'),
      spouseMiddle: get('owSpMiddle'),
      spouseBirth: get('owSpBirth'),
      spouseGender: get('owSpGender'),
      spouseCivil: get('owSpCivil'),
      spouseNationality: get('owSpNationality'),
      spouseCompany: get('owSpCompany'),
      spouseProfession: get('owSpProfession'),
      spouseTIN: get('owSpTIN'),
      spouseMobile: get('owSpMobile'),
      spouseHome: get('owSpHome'),
      spouseWork: get('owSpWork'),
      spouseEmailPersonal: get('owSpEmailPersonal'),
      spouseEmailWork: get('owSpEmailWork'),
      spouseHobbies: get('owSpHobbies'),
      spouseSports: get('owSpSports'),
      kids: get('owKids'),
      relatives: get('owRelatives'),
      helpers: get('owHelpers'),
      needs: get('owNeeds'),
      vehicles: get('owVehicles')
    };
    // emergency contact
    updated.emergencyName = get('owEmergencyName');
    updated.emergencyRelation = get('owEmergencyRelation');
    updated.emergencyContact = get('owEmergencyContact');
    updated.emergencyList = get('owEmergencyList');
    updated.contact = [updated.emergencyName, updated.emergencyRelation, updated.emergencyContact].filter(Boolean).join(' | ');
    setEditSubmitState(true);
    try{
      const existingOwner = editModalIndex >= 0 ? ownerRecords[editModalIndex] : null;
      const url = existingOwner && existingOwner.id
        ? '/api/owners/' + encodeURIComponent(existingOwner.id)
        : '/api/owners';
      const method = existingOwner && existingOwner.id ? 'PUT' : 'POST';
      const savedOwner = await requestJson(url, {
        method,
        body: JSON.stringify(updated)
      });

      if(editModalIndex >= 0 && ownerRecords[editModalIndex]){
        ownerRecords[editModalIndex] = savedOwner;
      } else {
        ownerRecords.push(savedOwner);
      }

      applyFilters();
      const editModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editInfoModal'));
      editModal.hide();
    } catch(error){
      console.error(error);
      alert('Unable to save owner record to the database.');
    } finally {
      setEditSubmitState(false);
    }
    });
  }
});
