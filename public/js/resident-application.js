(function () {
  const form = document.getElementById('editTenantForm') || document.getElementById('editOwnerForm');
  const modal = document.getElementById('editInfoModal');
  const alertBox = document.getElementById('applicationAlert');

  if (!form || !modal) {
    return;
  }

  const isTenant = !!document.getElementById('editTenantForm');
  const prefix = isTenant ? 'te' : 'ow';
  const get = (id) => modal.querySelector('#' + id);
  const availableUnits = [];
  const towerInput = get(prefix + 'Tower');
  const unitInput = get(prefix + 'Unit');
  const unitSuggestionsMenu = get(isTenant ? 'tenantUnitSuggestionsMenu' : 'ownerUnitSuggestionsMenu');
  const ownerNameInput = get(isTenant ? 'teOwnerName' : 'owCurrentOwnerName');
  let currentPage = 1;
  let isSubmitting = false;

  const showAlert = (message, type) => {
    if (!alertBox) {
      window.alert(message);
      return;
    }

    alertBox.textContent = message;
    alertBox.className = 'alert alert-' + type;
    alertBox.classList.remove('d-none');
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  const escapeHtml = (value) => String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');

  const maxPage = () => {
    const shortTerm = get('teLeaseTypeShort');
    return shortTerm && shortTerm.checked ? 1 : 3;
  };

  const applyTenantLeaseTypeMode = () => {
    if (!isTenant) {
      return;
    }

    const shortTerm = get('teLeaseTypeShort');
    const longTerm = get('teLeaseTypeLong');
    const leaseType = get('teLeaseType');
    const longTermLeaseFields = get('teLongTermLeaseFields');
    const longTermPage1Fields = get('teLongTermPage1Fields');
    const isShortTerm = !!(shortTerm && shortTerm.checked);

    if (leaseType) {
      leaseType.value = isShortTerm ? 'Short Term' : 'Long Term';
    }

    if (shortTerm && longTerm && !shortTerm.checked && !longTerm.checked) {
      longTerm.checked = true;
    }

    longTermLeaseFields?.classList.toggle('d-none', isShortTerm);
    longTermPage1Fields?.classList.toggle('d-none', isShortTerm);

    if (isShortTerm) {
      const contractStart = get('teContractStart');
      const contractEnd = get('teContractEnd');
      if (contractStart) {
        contractStart.value = '';
      }
      if (contractEnd) {
        contractEnd.value = '';
      }
    }

    if (currentPage > maxPage()) {
      currentPage = maxPage();
    }
  };

  const normalizeValue = (value) => String(value || '').trim().toLowerCase();

  const isUnitOccupied = (entry) => {
    return ['occupied', 'owner occupied', 'tenant occupied'].includes(normalizeValue(entry?.status));
  };

  const hideUnitSuggestions = () => {
    if (!unitSuggestionsMenu) {
      return;
    }

    unitSuggestionsMenu.classList.add('d-none');
    unitSuggestionsMenu.innerHTML = '';
  };

  const matchedUnit = () => {
    const tower = normalizeValue(towerInput?.value);
    const unit = normalizeValue(unitInput?.value);

    if (!tower || !unit) {
      return null;
    }

    return availableUnits.find((entry) => {
      return normalizeValue(entry.tower) === tower && normalizeValue(entry.unitNo) === unit;
    }) || null;
  };

  const refreshOwnerName = () => {
    if (!ownerNameInput) {
      return;
    }

    const unit = matchedUnit();
    ownerNameInput.value = unit && unit.owner && unit.owner !== '-'
      ? unit.owner
      : 'No owner assigned to this unit.';
  };

  const setUnitInvalid = (message) => {
    if (!unitInput) {
      return;
    }

    unitInput.classList.toggle('is-invalid', !!message);

    const feedback = unitInput.parentElement?.querySelector('.invalid-feedback');
    if (feedback && message) {
      feedback.textContent = message;
    }
  };

  const canUseSelectedUnit = () => {
    const unit = matchedUnit();

    if (!unit) {
      setUnitInvalid('');
      return true;
    }

    if (isUnitOccupied(unit)) {
      setUnitInvalid('This unit is occupied and cannot be chosen.');
      return false;
    }

    setUnitInvalid('');
    return true;
  };

  const refreshUnitSuggestions = () => {
    if (!unitSuggestionsMenu || !unitInput) {
      return;
    }

    const tower = normalizeValue(towerInput?.value);
    const search = normalizeValue(unitInput.value);

    if (!tower) {
      hideUnitSuggestions();
      refreshOwnerName();
      return;
    }

    const seenUnits = new Set();
    const filteredUnits = availableUnits
      .filter((entry) => normalizeValue(entry.tower) === tower)
      .filter((entry) => search === '' || normalizeValue(entry.unitNo).startsWith(search))
      .sort((left, right) => String(left.unitNo).localeCompare(String(right.unitNo), undefined, { numeric: true }))
      .filter((entry) => {
        const unitKey = normalizeValue(entry.unitNo);
        if (seenUnits.has(unitKey)) {
          return false;
        }
        seenUnits.add(unitKey);
        return true;
      });

    if (filteredUnits.length === 0) {
      hideUnitSuggestions();
      refreshOwnerName();
      return;
    }

    unitSuggestionsMenu.innerHTML = filteredUnits
      .map((entry) => {
        const statusLabel = entry.status || 'Vacant';
        const statusClass = isUnitOccupied(entry) ? 'text-bg-success' : statusLabel === 'Under Maintenance' ? 'text-bg-info' : 'text-bg-warning';
        const ownerLabel = entry.owner && entry.owner !== '-' ? entry.owner : 'No owner';
        const unitValue = escapeHtml(entry.unitNo);
        const isDisabled = isUnitOccupied(entry);
        const disabledAttrs = isDisabled ? ' disabled aria-disabled="true"' : '';
        const disabledClass = isDisabled ? ' disabled opacity-75' : '';

        return `<button type="button" class="list-group-item list-group-item-action d-flex align-items-start justify-content-between gap-3${disabledClass}" data-unit-value="${unitValue}" data-occupied="${isDisabled ? '1' : '0'}"${disabledAttrs}><span><span class="fw-semibold">${escapeHtml(entry.unitNo)}</span><span class="d-block small text-muted">${escapeHtml(ownerLabel)}</span></span><span class="badge ${statusClass}">${escapeHtml(statusLabel)}</span></button>`;
      })
      .join('');
    unitSuggestionsMenu.scrollTop = 0;
    unitSuggestionsMenu.classList.remove('d-none');
    refreshOwnerName();
    canUseSelectedUnit();
  };

  const loadUnits = async () => {
    try {
      const response = await fetch('/application-units', {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
      });

      if (!response.ok) {
        throw new Error('Unable to load units.');
      }

      const data = await response.json();
      availableUnits.splice(0, availableUnits.length, ...(Array.isArray(data) ? data : []));
      refreshUnitSuggestions();
      refreshOwnerName();
    } catch (error) {
      console.error(error);
    }
  };

  const moveToPageStart = () => {
    const activePage = modal.querySelector('.edit-page:not(.d-none)');
    const firstField = activePage?.querySelector('input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])');

    activePage?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    window.setTimeout(() => firstField?.focus({ preventScroll: true }), 250);
  };

  const showPage = (page, shouldMoveToStart = false) => {
    applyTenantLeaseTypeMode();
    currentPage = Math.min(Math.max(page, 1), maxPage());
    modal.querySelectorAll('.edit-page').forEach((item) => item.classList.add('d-none'));
    modal.querySelector('.edit-page[data-page="' + currentPage + '"]')?.classList.remove('d-none');
    modal.querySelectorAll('.page-num').forEach((item) => {
      const pageNumber = Number(item.dataset.page || 0);
      item.classList.toggle('active', pageNumber === currentPage);
      item.classList.toggle('d-none', pageNumber > maxPage());
    });

    const submitBtn = document.getElementById('submitEditBtn');
    if (submitBtn) {
      submitBtn.textContent = isSubmitting ? 'SUBMITTING...' : (currentPage === maxPage() ? 'SUBMIT' : 'NEXT');
      submitBtn.disabled = isSubmitting;
    }

    const backBtn = document.getElementById('backEditBtn');
    if (backBtn) {
      backBtn.classList.toggle('d-none', currentPage === 1);
      backBtn.disabled = isSubmitting;
    }

    if (shouldMoveToStart) {
      moveToPageStart();
    }
  };

  const cloneRow = (body) => {
    const template = body?.querySelector('tr');
    if (!template) {
      return;
    }

    const row = template.cloneNode(true);
    row.querySelectorAll('input, select, textarea').forEach((input) => {
      if (input.type === 'checkbox') {
        input.checked = false;
      } else {
        input.value = '';
      }
    });
    body.appendChild(row);
  };

  const bindAddButton = (buttonId, bodyId) => {
    document.getElementById(buttonId)?.addEventListener('click', function () {
      cloneRow(document.getElementById(bodyId));
    });
  };

  const rowsToText = (bodyId, selectors) => {
    const body = document.getElementById(bodyId);
    if (!body) {
      return '';
    }

    return Array.from(body.querySelectorAll('tr'))
      .map((row) => selectors.map((selector) => {
        const input = row.querySelector(selector);
        if (!input) {
          return '';
        }

        if (input.type === 'checkbox') {
          return input.checked ? 'Yes' : '';
        }

        return input.value.trim();
      }))
      .filter((parts) => parts.some(Boolean))
      .map((parts) => parts.join('|'))
      .join('\n');
  };

  const syncTableData = () => {
    const fieldMap = [
      ['kidsTableBody', prefix + (isTenant ? 'Kids' : 'Kids'), ['.kid-name', '.kid-gender', '.kid-age', '.kid-birthdate', '.kid-grade']],
      ['relativesTableBody', prefix + (isTenant ? 'Relatives' : 'Relatives'), ['.relative-name', '.relative-age', '.relative-relation']],
      ['helpersTableBody', prefix + (isTenant ? 'Helpers' : 'Helpers'), ['.helper-name', '.helper-position', '.helper-stayin', '.helper-stayout', '.helper-dayoff']],
      ['needsTableBody', prefix + (isTenant ? 'Needs' : 'Needs'), ['.need-name', '.need-pwd', '.need-others', '.need-description']],
      ['vehiclesTableBody', prefix + (isTenant ? 'Vehicles' : 'Vehicles'), ['.vehicle-type', '.vehicle-brand', '.vehicle-model', '.vehicle-color', '.vehicle-plate']],
    ];

    fieldMap.forEach(([bodyId, hiddenId, selectors]) => {
      const hidden = get(hiddenId);
      if (hidden) {
        hidden.value = rowsToText(bodyId, selectors);
      }
    });

    const emergencyPrefix = isTenant ? 'te' : 'ow';
    const emergencyRows = rowsToText('emergencyTableBody', [
      '.' + emergencyPrefix + 'EmergencyName',
      '.' + emergencyPrefix + 'EmergencyRelation',
      '.' + emergencyPrefix + 'EmergencyContact',
    ]);
    const emergencyHidden = get(emergencyPrefix + 'EmergencyList');
    if (emergencyHidden) {
      emergencyHidden.value = emergencyRows;
    }

    const firstEmergency = emergencyRows.split('\n')[0]?.split('|') || [];
    ['Name', 'Relation', 'Contact'].forEach((key, index) => {
      const input = get(emergencyPrefix + 'Emergency' + key);
      if (input) {
        input.value = firstEmergency[index] || '';
      }
    });
  };

  const submitApplication = async () => {
    if (!canUseSelectedUnit()) {
      showAlert('Please choose a vacant unit.', 'danger');
      return;
    }

    syncTableData();
    isSubmitting = true;
    showPage(currentPage);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'X-CSRF-TOKEN': form.querySelector('input[name="_token"]')?.value || '',
        },
        body: new FormData(form),
      });

      const payload = await response.json().catch(() => null);
      if (!response.ok) {
        const errors = payload?.errors ? Object.values(payload.errors).flat().join(' ') : null;
        throw new Error(errors || payload?.message || 'Unable to send application.');
      }

      form.querySelectorAll('input, select, textarea, button').forEach((item) => {
        item.disabled = true;
      });
      showAlert(payload?.message || 'Your application was sent for admin review.', 'success');
    } catch (error) {
      showAlert(error.message || 'Unable to send application.', 'danger');
    } finally {
      isSubmitting = false;
      showPage(currentPage);
    }
  };

  bindAddButton('addKidRowBtn', 'kidsTableBody');
  bindAddButton('addRelativeRowBtn', 'relativesTableBody');
  bindAddButton('addHelperRowBtn', 'helpersTableBody');
  bindAddButton('addNeedRowBtn', 'needsTableBody');
  bindAddButton('addVehicleRowBtn', 'vehiclesTableBody');
  bindAddButton('addEmergencyRowBtn', 'emergencyTableBody');

  towerInput?.addEventListener('change', function () {
    if (unitInput) {
      unitInput.value = '';
    }
    refreshUnitSuggestions();
  });

  unitInput?.addEventListener('input', function () {
    refreshUnitSuggestions();
    canUseSelectedUnit();
  });

  unitInput?.addEventListener('focus', function () {
    refreshUnitSuggestions();
  });

  unitInput?.addEventListener('blur', function () {
    window.setTimeout(hideUnitSuggestions, 150);
    refreshOwnerName();
    canUseSelectedUnit();
  });

  unitSuggestionsMenu?.addEventListener('mousedown', function (event) {
    const button = event.target.closest('[data-unit-value]');
    if (!button || !unitInput) {
      return;
    }

    if (button.dataset.occupied === '1' || button.disabled) {
      return;
    }

    unitInput.value = button.dataset.unitValue || '';
    hideUnitSuggestions();
    refreshOwnerName();
    canUseSelectedUnit();
  });

  document.getElementById('backEditBtn')?.addEventListener('click', function () {
      showPage(currentPage - 1, true);
  });

  document.getElementById('submitEditBtn')?.addEventListener('click', function () {
    if (isSubmitting) {
      return;
    }

    if (currentPage < maxPage()) {
      showPage(currentPage + 1, true);
      return;
    }

    submitApplication();
  });

  get('teLeaseTypeShort')?.addEventListener('change', function () {
    if (this.checked) {
      const longTerm = get('teLeaseTypeLong');
      if (longTerm) {
        longTerm.checked = false;
      }
    } else if (!get('teLeaseTypeLong')?.checked) {
      this.checked = true;
    }
    applyTenantLeaseTypeMode();
    showPage(currentPage, true);
  });

  get('teLeaseTypeLong')?.addEventListener('change', function () {
    if (this.checked) {
      const shortTerm = get('teLeaseTypeShort');
      if (shortTerm) {
        shortTerm.checked = false;
      }
    } else if (!get('teLeaseTypeShort')?.checked) {
      this.checked = true;
    }
    applyTenantLeaseTypeMode();
    showPage(currentPage, true);
  });

  applyTenantLeaseTypeMode();
  showPage(1);
  loadUnits();
})();
