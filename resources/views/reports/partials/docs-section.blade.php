<div class="docs-section" data-section="{{ $sectionId }}">
  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div class="me-auto">
      <div class="fw-semibold">{{ $title }}</div>
      <div class="text-muted small">Search, filter, and upload documents.</div>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <div class="input-group input-group-sm" style="min-width: 220px;">
        <input type="search" class="form-control" id="{{ $sectionId }}-search" placeholder="Search title or type" aria-label="Search documents">
        <button class="btn btn-outline-secondary btn-sm" type="button" aria-label="Search">
          <i class="bi bi-search"></i>
        </button>
      </div>
      <select class="form-select form-select-sm" id="{{ $sectionId }}-category">
        @foreach($categories as $value => $label)
          <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
      </select>
      <div class="btn-group btn-group-sm" role="group" aria-label="View mode">
        <input type="radio" class="btn-check" name="{{ $sectionId }}-view" id="{{ $sectionId }}-view-list" autocomplete="off" checked>
        <label class="btn btn-outline-secondary" for="{{ $sectionId }}-view-list"><i class="bi bi-list"></i></label>
        <input type="radio" class="btn-check" name="{{ $sectionId }}-view" id="{{ $sectionId }}-view-grid" autocomplete="off">
        <label class="btn btn-outline-secondary" for="{{ $sectionId }}-view-grid"><i class="bi bi-grid-3x3-gap"></i></label>
      </div>
      <button type="button" class="btn btn-outline-primary btn-sm" id="{{ $sectionId }}-upload-toggle">
        <i class="bi bi-upload"></i> Upload
      </button>
    </div>
  </div>

  <div id="{{ $sectionId }}-upload-panel" class="card d-none mb-3">
    <div class="card-body">
      <div class="row g-3 align-items-end">
        <div class="col-12 col-md-4">
          <label class="form-label fw-semibold" for="{{ $sectionId }}-file">File</label>
          <input type="file" class="form-control form-control-sm" id="{{ $sectionId }}-file" accept=".pdf,.png,.jpg,.jpeg,.doc,.docx" />
        </div>
        <div class="col-12 col-md-3">
          <label class="form-label fw-semibold" for="{{ $sectionId }}-category-input">Category</label>
          <input type="text" class="form-control form-control-sm" id="{{ $sectionId }}-category-input" placeholder="e.g. Contracts" />
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label fw-semibold" for="{{ $sectionId }}-desc">Description</label>
          <input type="text" class="form-control form-control-sm" id="{{ $sectionId }}-desc" placeholder="Optional" />
        </div>
        <div class="col-12 col-md-1 d-grid">
          <button type="button" class="btn btn-success btn-sm" id="{{ $sectionId }}-upload-btn">Add</button>
        </div>
      </div>
    </div>
  </div>

  <div id="{{ $sectionId }}-container" class="docs-container list-group view-list">
    <div class="text-muted border rounded p-3 bg-light">No documents available.</div>
  </div>
</div>


