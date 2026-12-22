@extends('admin.main.app')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

    :root {
        --si-accent: var(--amd-primary-color);
        --si-accent-bg: #EEF2FF;
        --si-accent-hover: var(--amd-primary-color);
        --si-danger: #DC2626;
        --si-danger-bg: #FEF2F2;
        --si-danger-hover: #B91C1C;
        --si-surface: #ffffff;
        --si-bg: #F8F9FB;
        --si-border: rgba(0,0,0,0.08);
        --si-border-hover: rgba(0,0,0,0.16);
        --si-text: #111827;
        --si-text-2: #6B7280;
        --si-text-3: #9CA3AF;
        --si-radius: 8px;
        --si-radius-lg: 12px;
        --si-focus-ring: 0 0 0 3px rgba(79,70,229,0.12);
        --si-transition: 0.15s ease;
    }

    * { box-sizing: border-box; }

    .pm-wrap {
        font-family: 'Inter', -apple-system, sans-serif;
        background: var(--si-bg);
        min-height: 100vh;
        padding: 2rem 1.5rem;
    }

    /* ── Page header ── */
    .pm-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .pm-header h1 { margin: 0 0 3px; font-size: 17px; font-weight: 600; color: var(--si-text); }
    .pm-header p  { margin: 0; font-size: 12px; color: var(--si-text-2); }

    /* ── Buttons ── */
    .pm-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border: 1px solid var(--si-border-hover);
        border-radius: var(--si-radius);
        background: var(--si-surface);
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        color: var(--si-text-2);
        cursor: pointer;
        text-decoration: none;
        transition: var(--si-transition);
        white-space: nowrap;
    }

    .pm-btn:hover { border-color: var(--si-accent); color: var(--si-accent); text-decoration: none; }

    .pm-btn-primary {
        background: var(--si-accent);
        color: #fff;
        border-color: var(--si-accent);
    }

    .pm-btn-primary:hover { background: var(--si-accent-hover); border-color: var(--si-accent-hover); color: #fff; }

    .pm-btn-danger {
        background: var(--si-danger);
        color: #fff;
        border-color: var(--si-danger);
    }

    .pm-btn-danger:hover { background: var(--si-danger-hover); border-color: var(--si-danger-hover); color: #fff; }

    .pm-btn-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

    /* ── Toolbar card ── */
    .pm-toolbar {
        background: var(--si-surface);
        border: 1px solid var(--si-border);
        border-radius: var(--si-radius-lg);
        padding: 0.875rem 1.25rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    /* Search */
    .pm-search {
        position: relative;
        flex: 1;
        min-width: 200px;
    }

    .pm-search i {
        position: absolute;
        top: 50%;
        left: 10px;
        transform: translateY(-50%);
        color: var(--si-text-3);
        font-size: 14px;
        pointer-events: none;
    }

    .pm-search input {
        width: 100%;
        height: 36px;
        border: 1px solid var(--si-border-hover);
        border-radius: var(--si-radius);
        background: var(--si-bg);
        padding: 0 32px 0 32px;
        font-family: inherit;
        font-size: 13px;
        color: var(--si-text);
        outline: none;
        transition: var(--si-transition);
    }

    .pm-search input:focus {
        border-color: var(--si-accent);
        box-shadow: var(--si-focus-ring);
        background: var(--si-surface);
    }

    .pm-search-clear {
        position: absolute;
        top: 50%;
        right: 6px;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        border: none;
        background: transparent;
        color: var(--si-text-3);
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 12px;
    }

    .pm-search-clear:hover { background: var(--si-bg); color: var(--si-text); }

    /* Toggle label */
    .pm-toggle-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border: 1px solid var(--si-border-hover);
        border-radius: var(--si-radius);
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        color: var(--si-text-2);
        cursor: pointer;
        user-select: none;
        white-space: nowrap;
    }

    .pm-toggle-label:hover { border-color: var(--si-accent); color: var(--si-accent); }
    .pm-toggle-label input { width: 14px; height: 14px; accent-color: var(--si-accent); cursor: pointer; }

    .pm-toolbar-count {
        font-size: 12px;
        font-weight: 600;
        color: var(--si-text-3);
        white-space: nowrap;
        margin-left: auto;
    }

    .pm-toolbar-count span { color: var(--si-accent); }

    /* ── Groups ── */
    .pm-groups { display: flex; flex-direction: column; gap: 1rem; }

    /* ── Group card ── */
    .pm-group {
        background: var(--si-surface);
        border: 1px solid var(--si-border);
        border-radius: var(--si-radius-lg);
        overflow: hidden;
    }

    .pm-group.hidden-by-search { display: none; }

    /* Group header — always visible, not a toggle */
    .pm-group-head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0.875rem 1.25rem;
        border-bottom: 1px solid var(--si-border);
        background: var(--si-bg);
    }

    .pm-group-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: var(--si-accent-bg);
        color: var(--si-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .pm-group-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--si-text);
        flex: 1;
    }

    .pm-group-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pm-group-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 99px;
        background: var(--si-surface);
        border: 1px solid var(--si-border);
        color: var(--si-text-2);
        white-space: nowrap;
    }

    .pm-group-badge .sel { color: var(--si-accent); }

    /* ── Permission rows ── */
    .pm-perm-list { padding: 0.5rem; display: flex; flex-direction: column; gap: 2px; }

    .pm-perm-row {
        display: grid;
        grid-template-columns: 20px 1fr auto auto;
        align-items: center;
        gap: 12px;
        padding: 9px 12px;
        border-radius: var(--si-radius);
        border: 1px solid transparent;
        cursor: pointer;
        transition: background var(--si-transition), border-color var(--si-transition);
    }

    .pm-perm-row:hover { background: var(--si-bg); }

    .pm-perm-row.is-selected {
        background: var(--si-accent-bg);
        border-color: rgba(79,70,229,0.15);
    }

    .pm-perm-row.d-none { display: none; }

    /* Checkbox */
    .pm-perm-row input[type="checkbox"] {
        width: 15px;
        height: 15px;
        accent-color: var(--si-accent);
        cursor: pointer;
        flex-shrink: 0;
    }

    /* Name + meta */
    .pm-perm-info { min-width: 0; }

    .pm-perm-name {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: var(--si-text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .pm-perm-meta {
        display: flex;
        gap: 12px;
        margin-top: 1px;
    }

    .pm-perm-meta span {
        font-size: 11px;
        color: var(--si-text-3);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .pm-perm-meta span em {
        font-style: normal;
        color: var(--si-text-2);
        font-weight: 500;
    }

    /* Action icons — always visible, subtle */
    .pm-perm-acts {
        display: flex;
        align-items: center;
        gap: 3px;
        flex-shrink: 0;
    }

    .pm-icon-btn {
        width: 30px;
        height: 30px;
        border-radius: var(--si-radius);
        border: 1px solid transparent;
        background: transparent;
        color: var(--si-text-3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
        transition: var(--si-transition);
    }

    .pm-icon-btn:hover { background: var(--si-bg); border-color: var(--si-border); color: var(--si-text); text-decoration: none; }
    .pm-icon-btn.danger:hover { background: var(--si-danger-bg); border-color: #FECACA; color: var(--si-danger); }

    /* ── Empty states ── */
    .pm-empty {
        text-align: center;
        padding: 3rem 1.5rem;
        border: 1px dashed var(--si-border-hover);
        border-radius: var(--si-radius-lg);
        background: var(--si-surface);
    }

    .pm-empty i { font-size: 28px; color: var(--si-text-3); margin-bottom: 10px; display: block; }
    .pm-empty h5 { margin: 0 0 5px; font-size: 14px; font-weight: 600; color: var(--si-text); }
    .pm-empty p  { margin: 0; font-size: 12px; color: var(--si-text-2); }

    /* ── Bulk action bar ── */
    .pm-bulkbar {
        position: sticky;
        bottom: 16px;
        z-index: 30;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 1rem;
        padding: 12px 16px;
        border: 1px solid var(--si-border-hover);
        border-radius: var(--si-radius-lg);
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }

    .pm-bulkbar.show { display: flex; }

    .pm-bulkbar-left { display: flex; align-items: center; gap: 10px; }

    .pm-bulkbar-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--si-accent-bg);
        color: var(--si-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .pm-bulkbar-info strong { display: block; font-size: 13px; font-weight: 600; color: var(--si-text); }
    .pm-bulkbar-info small  { font-size: 11px; color: var(--si-text-2); }

    /* ── No search results ── */
    #noSearchResults { margin-top: 0.75rem; }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .pm-wrap { padding: 1rem; }

        .pm-perm-row {
            grid-template-columns: 20px 1fr auto;
        }

        .pm-perm-meta { display: none; }

        .pm-bulkbar {
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: 12px;
            flex-direction: column;
            align-items: stretch;
        }

        .pm-btn-group { width: 100%; }
        .pm-btn-group > * { flex: 1; justify-content: center; }
    }
</style>
@endpush

@section('content')

<div class="pm-wrap">

    {{-- Page header --}}
    <div class="pm-header">
        <div>
            <h1>Permission Management</h1>
            <p>Manage and organise application permissions by group</p>
        </div>
        <a href="{{ route('permission.create') }}" class="pm-btn pm-btn-primary">
            <i class="ri-add-circle-line"></i> Add permission
        </a>
    </div>

    {{-- Toolbar --}}
    <div class="pm-toolbar">
        <div class="pm-search">
            <i class="ri-search-line"></i>
            <input type="text" id="permissionSearch" placeholder="Search by name, controller, or action…">
            <button type="button" id="clearSearchBtn" class="pm-search-clear">
                <i class="ri-close-line"></i>
            </button>
        </div>

        <label class="pm-toggle-label" for="selectAllPermissions">
            <input type="checkbox" id="selectAllPermissions">
            Select all
        </label>

        <div class="pm-toolbar-count">
            <span id="toolbarSelectedCount">0</span> selected
        </div>
    </div>

    {{-- Empty dataset --}}
    @if (empty($data['records']) || count($data['records']) === 0)
        <div class="pm-empty">
            <i class="ri-shield-keyhole-line"></i>
            <h5>No permissions found</h5>
            <p>Click "Add permission" to create your first one.</p>
        </div>

    @else
        <div id="permissionGroupStack" class="pm-groups">

            @foreach ($data['records'] as $groupName => $permissions)
                @php
                    $groupSlug = \Illuminate\Support\Str::slug($groupName) . '-' . $loop->iteration;
                    $groupTotal = count($permissions);
                @endphp

                <div class="pm-group"
                     data-group
                     data-group-slug="{{ $groupSlug }}"
                     data-group-name="{{ strtolower($groupName) }}">

                    {{-- Group header --}}
                    <div class="pm-group-head">
                        <div class="pm-group-icon">
                            <i class="ri-shield-line"></i>
                        </div>

                        <span class="pm-group-name">{{ $groupName }}</span>

                        <div class="pm-group-actions">
                            <span class="pm-group-badge" id="groupCount-{{ $groupSlug }}">
                                <span class="sel">0</span> / {{ $groupTotal }}
                            </span>

                            <label class="pm-toggle-label" for="groupSelectAll-{{ $groupSlug }}" style="padding: 5px 10px; font-size: 12px;">
                                <input
                                    type="checkbox"
                                    id="groupSelectAll-{{ $groupSlug }}"
                                    class="group-select-all"
                                    data-group-slug="{{ $groupSlug }}"
                                >
                                All
                            </label>
                        </div>
                    </div>

                    {{-- Permission rows --}}
                    <div class="pm-perm-list">
                        @foreach ($permissions as $item)
                            <div
                                class="pm-perm-row"
                                id="permission-row-{{ $item->id }}"
                                data-permission-row
                                data-group-slug="{{ $groupSlug }}"
                                data-search="{{ strtolower($item->name . ' ' . $item->controller . ' ' . $item->action . ' ' . $groupName) }}"
                            >
                                <input
                                    type="checkbox"
                                    class="permission-checkbox"
                                    value="{{ $item->id }}"
                                    data-group-slug="{{ $groupSlug }}"
                                    aria-label="Select {{ $item->name }}"
                                >

                                <div class="pm-perm-info">
                                    <span class="pm-perm-name">{{ $item->name }}</span>
                                    <div class="pm-perm-meta">
                                        <span><em>Controller:</em> {{ $item->controller }}</span>
                                        <span><em>Action:</em> {{ $item->action }}</span>
                                    </div>
                                </div>

                                {{-- hidden spans for group state tracking --}}
                                <span id="groupSubtitle-{{ $groupSlug }}" style="display:none"></span>
                                <span id="groupSelectedText-{{ $groupSlug }}" style="display:none"></span>

                                <div class="pm-perm-acts">
                                    <a href="{{ route('permission.edit', $item->id) }}"
                                       class="pm-icon-btn"
                                       title="Edit"
                                       data-bs-toggle="tooltip">
                                        <i class="ri-pencil-line"></i>
                                    </a>

                                    <form action="{{ route('permission.destroy', $item->id) }}"
                                          method="POST"
                                          class="delete-form d-inline-block m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="pm-icon-btn danger"
                                                title="Delete"
                                                data-bs-toggle="tooltip">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            @endforeach

        </div>

        {{-- No search results --}}
        <div id="noSearchResults" class="pm-empty d-none">
            <i class="ri-search-line"></i>
            <h5>No matching permissions</h5>
            <p>Try a different search term or clear the filter.</p>
        </div>

        {{-- Bulk action bar --}}
        <div id="bulkActionBar" class="pm-bulkbar">
            <div class="pm-bulkbar-left">
                <div class="pm-bulkbar-icon"><i class="ri-checkbox-multiple-line"></i></div>
                <div class="pm-bulkbar-info">
                    <strong><span id="selectedCount">0</span> permissions selected</strong>
                    <small>Apply a bulk action below</small>
                </div>
            </div>

            <div class="pm-btn-group">
                <button type="button" id="clearSelectionBtn" class="pm-btn">
                    <i class="ri-close-line"></i> Clear
                </button>
                <button type="button" id="bulkDeleteBtn" class="pm-btn pm-btn-danger" onclick="handleBulkDelete()">
                    <i class="ri-delete-bin-line"></i> Delete selected
                </button>
            </div>
        </div>

    @endif
</div>

<script>
    const bulkDeleteUrl = "{{ route('permission.bulk.delete') }}";
    const csrfToken = "{{ csrf_token() }}";
</script>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const globalSelect    = document.getElementById('selectAllPermissions');
        const groupToggles    = document.querySelectorAll('.group-select-all');
        const rowCheckboxes   = () => document.querySelectorAll('.permission-checkbox');
        const rowElements     = () => document.querySelectorAll('[data-permission-row]');
        const searchInput     = document.getElementById('permissionSearch');
        const clearSearchBtn  = document.getElementById('clearSearchBtn');
        const bulkActionBar   = document.getElementById('bulkActionBar');
        const noSearchResults = document.getElementById('noSearchResults');
        const clearSelectionBtn = document.getElementById('clearSelectionBtn');
        const groupCards      = document.querySelectorAll('[data-group]');

        const selectedCountEls = [
            document.getElementById('selectedCount'),
            document.getElementById('toolbarSelectedCount')
        ].filter(Boolean);

        function getCheckedBoxes() {
            return Array.from(rowCheckboxes()).filter(cb => cb.checked);
        }

        function getGroupCheckboxes(groupSlug) {
            return Array.from(document.querySelectorAll(`.permission-checkbox[data-group-slug="${groupSlug}"]`));
        }

        function updateRowVisual(row) {
            const checkbox = row.querySelector('.permission-checkbox');
            row.classList.toggle('is-selected', checkbox.checked);
        }

        function updateSelectedCountUI() {
            const count = getCheckedBoxes().length;
            selectedCountEls.forEach(el => el.textContent = count);
            if (bulkActionBar) bulkActionBar.classList.toggle('show', count > 0);
        }

        function updateGroupState(groupSlug) {
            const groupBoxes = getGroupCheckboxes(groupSlug);
            const total   = groupBoxes.length;
            const checked = groupBoxes.filter(cb => cb.checked).length;

            const groupSelectAll = document.querySelector(`.group-select-all[data-group-slug="${groupSlug}"]`);
            const groupCount     = document.getElementById(`groupCount-${groupSlug}`);

            if (groupCount) {
                groupCount.innerHTML = `<span class="sel">${checked}</span> / ${total}`;
            }

            if (groupSelectAll) {
                if (checked === 0) {
                    groupSelectAll.checked = false;
                    groupSelectAll.indeterminate = false;
                } else if (checked === total) {
                    groupSelectAll.checked = true;
                    groupSelectAll.indeterminate = false;
                } else {
                    groupSelectAll.checked = false;
                    groupSelectAll.indeterminate = true;
                }
            }
        }

        function updateGlobalState() {
            const boxes   = Array.from(rowCheckboxes());
            const checked = boxes.filter(cb => cb.checked).length;
            if (!globalSelect) return;
            if (checked === 0) {
                globalSelect.checked = false;
                globalSelect.indeterminate = false;
            } else if (checked === boxes.length) {
                globalSelect.checked = true;
                globalSelect.indeterminate = false;
            } else {
                globalSelect.checked = false;
                globalSelect.indeterminate = true;
            }
        }

        function refreshSelectionUI() {
            rowElements().forEach(updateRowVisual);
            groupCards.forEach(group => updateGroupState(group.dataset.groupSlug));
            updateGlobalState();
            updateSelectedCountUI();
        }

        function toggleAllSelection(checked) {
            rowCheckboxes().forEach(cb => cb.checked = checked);
            refreshSelectionUI();
        }

        function toggleGroupSelection(groupSlug, checked) {
            getGroupCheckboxes(groupSlug).forEach(cb => cb.checked = checked);
            refreshSelectionUI();
        }

        function applySearch() {
            if (!searchInput) return;
            const term = searchInput.value.toLowerCase().trim();
            let visibleGroups = 0;

            clearSearchBtn.style.display = term ? 'inline-flex' : 'none';

            groupCards.forEach(group => {
                const rows = group.querySelectorAll('[data-permission-row]');
                let groupHasVisible = false;

                rows.forEach(row => {
                    const match = !term || (row.dataset.search || '').includes(term);
                    row.classList.toggle('d-none', !match);
                    if (match) groupHasVisible = true;
                });

                group.classList.toggle('hidden-by-search', !groupHasVisible);
                if (groupHasVisible) visibleGroups++;
            });

            if (noSearchResults) noSearchResults.classList.toggle('d-none', visibleGroups > 0);
        }

        // Global select
        if (globalSelect) {
            globalSelect.addEventListener('change', function () {
                toggleAllSelection(this.checked);
            });
        }

        // Group selects
        groupToggles.forEach(toggle => {
            toggle.addEventListener('change', function () {
                toggleGroupSelection(this.dataset.groupSlug, this.checked);
            });
        });

        // Row checkbox change
        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('permission-checkbox')) {
                refreshSelectionUI();
            }
        });

        // Click row to toggle checkbox
        document.addEventListener('click', function (e) {
            const row = e.target.closest('[data-permission-row]');
            if (!row) return;

            if (
                e.target.closest('.pm-perm-acts') ||
                e.target.closest('a') ||
                e.target.closest('button') ||
                e.target.closest('form') ||
                e.target.closest('input')
            ) return;

            const checkbox = row.querySelector('.permission-checkbox');
            if (!checkbox) return;
            checkbox.checked = !checkbox.checked;
            refreshSelectionUI();
        });

        // Search
        if (searchInput) searchInput.addEventListener('input', applySearch);

        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function () {
                searchInput.value = '';
                applySearch();
                searchInput.focus();
            });
        }

        if (clearSelectionBtn) clearSelectionBtn.addEventListener('click', () => toggleAllSelection(false));

        refreshSelectionUI();
        applySearch();
    });

    function handleBulkDelete() {
        const selectedBoxes = document.querySelectorAll('.permission-checkbox:checked');
        const ids = Array.from(selectedBoxes).map(cb => cb.value);
        if (!ids.length) return;

        Swal.fire({
            title: 'Delete selected permissions?',
            text: `You are about to delete ${ids.length} permission(s). This cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (!result.isConfirmed) return;

            fetch(bulkDeleteUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ _method: 'DELETE', ids: ids })
            })
            .then(res => res.json())
            .then(data => {
                Swal.fire({
                    icon: data.success ? (data.is_partial ? 'warning' : 'success') : 'error',
                    title: data.success ? 'Request processed' : 'Action failed',
                    text: data.message,
                });

                if (data.deleted_ids?.length) {
                    data.deleted_ids.forEach(id => {
                        const row = document.getElementById(`permission-row-${id}`);
                        if (row) {
                            row.style.transition = 'opacity .2s ease, transform .2s ease';
                            row.style.opacity = '0';
                            row.style.transform = 'translateY(-4px)';
                            setTimeout(() => row.remove(), 220);
                        }
                    });
                }

                if (data.blocked_ids?.length) {
                    data.blocked_ids.forEach(id => {
                        const row = document.getElementById(`permission-row-${id}`);
                        if (row) {
                            const cb = row.querySelector('.permission-checkbox');
                            if (cb) cb.checked = false;
                        }
                    });
                }

                setTimeout(() => {
                    // Remove empty groups
                    document.querySelectorAll('[data-group]').forEach(group => {
                        if (!group.querySelectorAll('[data-permission-row]').length) group.remove();
                    });

                    // Reset global checkbox
                    const globalSelect = document.getElementById('selectAllPermissions');
                    if (globalSelect) { globalSelect.checked = false; globalSelect.indeterminate = false; }

                    // Update row visuals
                    document.querySelectorAll('.permission-checkbox').forEach(cb => {
                        const row = cb.closest('[data-permission-row]');
                        if (row) row.classList.toggle('is-selected', cb.checked);
                    });

                    // Update group badges
                    document.querySelectorAll('[data-group]').forEach(group => {
                        const slug   = group.dataset.groupSlug;
                        const boxes  = Array.from(document.querySelectorAll(`.permission-checkbox[data-group-slug="${slug}"]`));
                        const checked = boxes.filter(cb => cb.checked).length;
                        const total   = boxes.length;
                        const groupCount = document.getElementById(`groupCount-${slug}`);
                        if (groupCount) groupCount.innerHTML = `<span class="sel">${checked}</span> / ${total}`;

                        const gsa = document.querySelector(`.group-select-all[data-group-slug="${slug}"]`);
                        if (gsa) {
                            gsa.checked = checked > 0 && checked === total;
                            gsa.indeterminate = checked > 0 && checked < total;
                        }
                    });

                    // Update counts
                    const checkedCount = document.querySelectorAll('.permission-checkbox:checked').length;
                    document.querySelectorAll('#selectedCount, #toolbarSelectedCount').forEach(el => el.textContent = checkedCount);
                    const bar = document.getElementById('bulkActionBar');
                    if (bar) bar.classList.toggle('show', checkedCount > 0);

                    // Show empty state if all gone
                    const remaining = document.querySelectorAll('[data-permission-row]').length;
                    const groupStack = document.getElementById('permissionGroupStack');
                    if (remaining === 0 && groupStack) {
                        groupStack.innerHTML = `
                            <div class="pm-empty">
                                <i class="ri-shield-keyhole-line"></i>
                                <h5>No permissions remaining</h5>
                                <p>All permissions have been deleted.</p>
                            </div>`;
                    }
                }, 260);
            })
            .catch(err => {
                Swal.fire({ icon: 'error', title: 'Server error', text: err.message || 'Something went wrong.' });
            });
        });
    }
</script>
@endpush
