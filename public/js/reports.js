document.addEventListener('DOMContentLoaded', function () {
  const sections = ['owners', 'tenants', 'units'];
  const docData = {
    owners: [],
    tenants: [],
    units: [],
  };

  function formatDate(date) {
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
  }

  function getDocIcon(category, type) {
    if (type === 'photo' || category === 'photos') return 'bi-image';
    if (category === 'billing') return 'bi-receipt';
    if (category === 'leases' || category === 'contracts') return 'bi-file-earmark-pdf';
    return 'bi-file-earmark-text';
  }

  function renderDocs(section) {
    const container = document.getElementById(`${section}-container`);
    const categorySelect = document.getElementById(`${section}-category`);
    const searchInput = document.getElementById(`${section}-search`);
    if (!container || !categorySelect) return;

    const category = categorySelect.value || 'all';
    const query = (searchInput?.value || '').toLowerCase().trim();
    const entries = (docData[section] || []).filter((doc) => {
      const matchesCategory = category === 'all' || (doc.category || '').toLowerCase() === category.toLowerCase();
      const hay = `${doc.title || ''} ${doc.type || ''} ${doc.description || ''}`.toLowerCase();
      const matchesSearch = !query || hay.includes(query);
      return matchesCategory && matchesSearch;
    });

    if (!entries.length) {
      container.innerHTML = '<div class="text-muted border rounded p-3 bg-light">No documents available.</div>';
      return;
    }

    container.innerHTML = entries
      .map((doc) => {
        const categoryLabel = (doc.category || 'general');
        const lowerType = (doc.type || '').toLowerCase();
        const type = lowerType === 'jpg' || lowerType === 'jpeg' || lowerType === 'png' ? 'photo' : 'file';
        const thumbClass = type === 'photo'
          ? 'bg-info-subtle text-info-emphasis'
          : categoryLabel === 'billing'
            ? 'bg-warning-subtle text-warning-emphasis'
            : 'bg-primary-subtle text-primary';
        return `
          <div class="doc-card list-group-item d-flex align-items-start gap-3" data-category="${categoryLabel}" data-type="${type}">
            <div class="doc-thumb ${thumbClass}"><i class="bi ${getDocIcon(categoryLabel, type)}"></i></div>
            <div class="doc-info flex-grow-1">
              <div class="doc-title fw-semibold">${doc.title || 'Untitled Document'}</div>
              <div class="doc-meta text-muted small">${doc.type || 'FILE'} · ${doc.size || '-'} · Uploaded ${doc.uploaded || '-'}</div>
              <span class="badge text-bg-light border">${categoryLabel.charAt(0).toUpperCase() + categoryLabel.slice(1)}</span>
            </div>
            <div class="doc-actions d-flex gap-2">
              <button class="btn btn-sm btn-outline-secondary" title="Open"><i class="bi bi-eye"></i></button>
              <button class="btn btn-sm btn-outline-primary" title="Download"><i class="bi bi-download"></i></button>
              <button class="btn btn-sm btn-outline-danger" title="Delete" data-remove="1"><i class="bi bi-trash"></i></button>
            </div>
          </div>`;
      })
      .join('');
  }

  function wireSection(section) {
    const categorySelect = document.getElementById(`${section}-category`);
    const searchInput = document.getElementById(`${section}-search`);
    const viewList = document.getElementById(`${section}-view-list`);
    const viewGrid = document.getElementById(`${section}-view-grid`);
    const container = document.getElementById(`${section}-container`);
    const uploadToggle = document.getElementById(`${section}-upload-toggle`);
    const uploadPanel = document.getElementById(`${section}-upload-panel`);
    const uploadBtn = document.getElementById(`${section}-upload-btn`);
    const fileInput = document.getElementById(`${section}-file`);
    const categoryInput = document.getElementById(`${section}-category-input`);
    const descInput = document.getElementById(`${section}-desc`);

    if (categorySelect) categorySelect.addEventListener('change', () => renderDocs(section));
    if (searchInput) searchInput.addEventListener('input', () => renderDocs(section));
    if (viewList && container) {
      viewList.addEventListener('change', () => {
        container.classList.remove('view-grid');
        container.classList.add('view-list');
      });
    }
    if (viewGrid && container) {
      viewGrid.addEventListener('change', () => {
        container.classList.add('view-grid');
        container.classList.remove('view-list');
      });
    }
    if (uploadToggle && uploadPanel) {
      uploadToggle.addEventListener('click', () => {
        uploadPanel.classList.toggle('d-none');
      });
    }
    if (uploadBtn) {
      uploadBtn.addEventListener('click', () => {
        const file = fileInput?.files?.[0];
        const cat = (categoryInput?.value || '').trim();
        if (!file || !cat) {
          if (fileInput) fileInput.classList.toggle('is-invalid', !file);
          if (categoryInput) categoryInput.classList.toggle('is-invalid', !cat);
          return;
        }
        const ext = file.name.includes('.') ? file.name.split('.').pop() : 'FILE';
        const entry = {
          title: file.name + (descInput?.value ? ` - ${descInput.value.trim()}` : ''),
          category: cat.toLowerCase(),
          type: ext.toUpperCase(),
          size: '-',
          uploaded: formatDate(new Date()),
          description: descInput?.value || '',
        };
        docData[section] = docData[section] || [];
        docData[section].push(entry);
        if (fileInput) fileInput.value = '';
        if (categoryInput) categoryInput.value = '';
        if (descInput) descInput.value = '';
        renderDocs(section);
        if (uploadPanel) uploadPanel.classList.add('d-none');
      });
    }

    if (container) {
      container.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('[data-remove="1"]');
        if (!removeBtn) return;
        const card = e.target.closest('.doc-card');
        if (!card) return;
        const title = card.querySelector('.doc-title')?.textContent || '';
        docData[section] = (docData[section] || []).filter((doc) => doc.title !== title);
        renderDocs(section);
      });
    }

    renderDocs(section);
  }

  sections.forEach(wireSection);
});
