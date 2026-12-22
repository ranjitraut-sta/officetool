@extends('admin.main.app')

@push('styles')
    <style>
        :root {
            --bg: #f6f8fb;
            --surface: #ffffff;
            --surface-muted: #fafbfc;
            --border: #e5e7eb;
            --border-strong: #d7dce3;
            --text: #111827;
            --text-soft: #6b7280;
            --text-muted: #9ca3af;
            --primary: #111827;
            --accent: #2563eb;
            --accent-soft: #eff6ff;
            --success: #16a34a;
            --success-soft: #f0fdf4;
            --shadow-sm: 0 1px 2px rgba(16, 24, 40, 0.04);
            --shadow-md: 0 8px 24px rgba(16, 24, 40, 0.06);
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 10px;
            --transition: 0.2s ease;
        }

        .permission-page {
            max-width: 1180px;
            margin: 0 auto;
        }

        .permission-layout {
            display: grid;
            gap: 20px;
        }

        .ui-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .page-header {
            padding: 24px 28px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .page-eyebrow {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .page-title {
            margin: 0;
            font-size: 28px;
            line-height: 1.2;
            font-weight: 700;
            color: var(--text);
        }

        .page-subtitle {
            margin: 8px 0 0;
            color: var(--text-soft);
            font-size: 14px;
        }

        .btn-neutral,
        .btn-primary-soft,
        .btn-save {
            border-radius: 12px;
            font-weight: 600;
            padding: 10px 16px;
            transition: var(--transition);
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .btn-neutral:hover,
        .btn-primary-soft:hover {
            border-color: var(--border-strong);
            background: #f9fafb;
            color: var(--text);
        }

        .btn-primary-soft {
            background: var(--accent-soft);
            color: var(--accent);
            border-color: #dbeafe;
        }

        .btn-save {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            padding-inline: 18px;
            box-shadow: var(--shadow-sm);
        }

        .btn-save:hover {
            background: #0b1220;
            border-color: #0b1220;
            color: #fff;
        }

        .section-card {
            padding: 24px 28px;
        }

        .section-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            margin: 0;
        }

        .section-description {
            margin: 6px 0 0;
            font-size: 13px;
            color: var(--text-soft);
        }

        .role-info-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 16px;
        }

        .role-panel,
        .summary-panel {
            border: 1px solid var(--border);
            background: var(--surface-muted);
            border-radius: 14px;
            padding: 18px;
        }

        .role-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .role-name {
            font-size: 22px;
            font-weight: 700;
            color: var(--text);
            margin: 0;
        }

        .role-meta {
            margin-top: 8px;
            color: var(--text-soft);
            font-size: 14px;
        }

        .summary-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .summary-stat {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
        }

        .summary-stat-value {
            font-size: 22px;
            line-height: 1;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 6px;
        }

        .summary-stat-label {
            font-size: 12px;
            color: var(--text-soft);
            text-transform: uppercase;
            letter-spacing: .06em;
            font-weight: 700;
        }

        .toolbar {
            display: grid;
            grid-template-columns: minmax(240px, 1fr) auto auto;
            gap: 12px;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-control {
            position: relative;
        }

        .search-control i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
        }

        .search-control input {
            width: 100%;
            height: 44px;
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 0 42px 0 40px;
            background: #fff;
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: var(--transition);
        }

        .search-control input:focus {
            border-color: #c7d2fe;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.08);
        }

        .clear-search-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 26px;
            height: 26px;
            border-radius: 999px;
            border: 0;
            background: transparent;
            color: var(--text-muted);
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .clear-search-btn:hover {
            background: #f3f4f6;
            color: var(--text);
        }

        .toolbar-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .checkbox-inline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            margin: 0;
        }

        .checkbox-inline:hover {
            background: #f9fafb;
            border-color: var(--border-strong);
        }

        .checkbox-inline input {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .group-list {
            display: grid;
            gap: 16px;
        }

        .permission-group {
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
        }

        .permission-group.hidden-by-search {
            display: none;
        }

        .group-header-btn {
            width: 100%;
            padding: 18px 20px;
            background: #fff;
            border: 0;
            border-bottom: 1px solid transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            text-align: left;
            cursor: pointer;
            transition: var(--transition);
        }

        .group-header-btn:hover {
            background: #fafafa;
        }

        .permission-group.expanded .group-header-btn {
            border-bottom-color: var(--border);
        }

        .group-main {
            min-width: 0;
        }

        .group-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }

        .group-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
        }

        .group-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f3f4f6;
            color: var(--text-soft);
            font-size: 12px;
            font-weight: 600;
        }

        .group-subtitle {
            font-size: 13px;
            color: var(--text-soft);
        }

        .group-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .group-count {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-soft);
            background: #f9fafb;
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 6px 10px;
        }

        .group-chevron {
            color: var(--text-muted);
            transition: transform var(--transition);
        }

        .permission-group.expanded .group-chevron {
            transform: rotate(180deg);
        }

        .group-body {
            display: none;
            padding: 18px 20px 20px;
            background: #fff;
        }

        .permission-group.expanded .group-body {
            display: block;
        }

        .group-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .group-helper-text {
            font-size: 13px;
            color: var(--text-soft);
        }

        .permission-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .permission-option {
            position: relative;
        }

        .permission-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .permission-pill {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            min-height: 52px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            padding: 12px 14px;
            cursor: pointer;
            transition: var(--transition);
        }

        .permission-pill:hover {
            border-color: var(--border-strong);
            background: #fafafa;
        }

        .permission-option input:checked + .permission-pill {
            border-color: #c7d2fe;
            background: #f8fbff;
            box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.08);
        }

        .permission-pill-text {
            min-width: 0;
        }

        .permission-pill-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            line-height: 1.35;
            word-break: break-word;
        }

        .permission-pill-state {
            width: 22px;
            height: 22px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: #fff;
            color: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition);
            font-size: 11px;
        }

        .permission-option input:checked + .permission-pill .permission-pill-state {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .empty-state {
            display: none;
            padding: 32px 20px;
            text-align: center;
            border: 1px dashed var(--border);
            border-radius: 14px;
            background: #fafafa;
        }

        .empty-state i {
            font-size: 28px;
            color: var(--text-muted);
            margin-bottom: 10px;
            display: inline-block;
        }

        .empty-title {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }

        .empty-text {
            margin: 0;
            color: var(--text-soft);
            font-size: 14px;
        }

        .action-bar {
            position: sticky;
            bottom: 16px;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px 18px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(229, 231, 235, 0.9);
            border-radius: 16px;
            box-shadow: var(--shadow-md);
        }

        .action-copy {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .action-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
            margin: 0;
        }

        .action-subtitle {
            font-size: 13px;
            color: var(--text-soft);
            margin: 0;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .selection-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: #fff;
        }

        @media (max-width: 991px) {
            .role-info-grid {
                grid-template-columns: 1fr;
            }

            .permission-options {
                grid-template-columns: 1fr;
            }

            .toolbar {
                grid-template-columns: 1fr;
            }

            .toolbar-actions {
                width: 100%;
            }

            .toolbar-actions > * {
                flex: 1 1 auto;
            }
        }

        @media (max-width: 767px) {
            .page-header,
            .section-card {
                padding: 18px;
            }

            .page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .summary-stats {
                grid-template-columns: 1fr;
            }

            .group-header-btn {
                padding: 16px;
            }

            .group-body {
                padding: 16px;
            }

            .group-right {
                gap: 8px;
            }

            .group-count {
                font-size: 12px;
            }

            .action-bar {
                position: static;
                margin-top: 8px;
                flex-direction: column;
                align-items: stretch;
            }

            .action-buttons {
                justify-content: stretch;
            }

            .action-buttons > * {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')
    <div class="permission-page">
        <form action="{{ route('role.permission.store') }}" method="POST" id="permissionForm">
            @csrf
            <input type="hidden" name="role_id" value="{{ $data['RoleId'] }}">

            <div class="permission-layout">

                {{-- Page Header --}}
                <div class="ui-card page-header">
                    <div>
                        <div class="page-eyebrow">Access Control</div>
                        <h1 class="page-title">Manage Role Permissions</h1>
                        <p class="page-subtitle">
                            Review and assign permissions for this role using a clean grouped layout.
                        </p>
                    </div>

                    <a href="{{ route('role.index') }}" class="btn-neutral">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to Roles</span>
                    </a>
                </div>

                {{-- Role Info --}}
                <div class="ui-card section-card">
                    <div class="section-head">
                        <div>
                            <h2 class="section-title">Role Info</h2>
                            <p class="section-description">
                                Basic context and permission summary for the selected role.
                            </p>
                        </div>
                    </div>

                    <div class="role-info-grid">
                        <div class="role-panel">
                            <div class="role-label">Role Name</div>
                            <h3 class="role-name">{{ $data['getRollName'] }}</h3>
                            <div class="role-meta">
                                Changes made below will update which permissions are attached to this role.
                            </div>
                        </div>

                        <div class="summary-panel">
                            <div class="summary-stats">
                                <div class="summary-stat">
                                    <div class="summary-stat-value" id="statTotal">0</div>
                                    <div class="summary-stat-label">Total</div>
                                </div>
                                <div class="summary-stat">
                                    <div class="summary-stat-value" id="statAssigned">0</div>
                                    <div class="summary-stat-label">Assigned</div>
                                </div>
                                <div class="summary-stat">
                                    <div class="summary-stat-value" id="statUnassigned">0</div>
                                    <div class="summary-stat-label">Unassigned</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Permissions --}}
                <div class="ui-card section-card">
                    <div class="section-head">
                        <div>
                            <h2 class="section-title">Permissions</h2>
                            <p class="section-description">
                                Permissions are grouped for easier scanning and faster bulk editing.
                            </p>
                        </div>
                    </div>

                    <div class="toolbar">
                        <div class="search-control">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="permissionSearch" placeholder="Search permissions..." autocomplete="off">
                            <button type="button" class="clear-search-btn" id="clearSearch">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <div class="toolbar-actions">
                            <label class="checkbox-inline" for="masterSelectAll">
                                <input type="checkbox" id="masterSelectAll">
                                <span>Select all</span>
                            </label>
                        </div>

                        <div class="toolbar-actions">
                            <button type="button" class="btn-primary-soft" id="expandCollapseAll">
                                <i class="fa-solid fa-chevron-down"></i>
                                <span>Expand all</span>
                            </button>
                        </div>
                    </div>

                    <div class="empty-state" id="noResults">
                        <i class="fa-regular fa-folder-open"></i>
                        <h4 class="empty-title">No matching permissions</h4>
                        <p class="empty-text">Try a different search term or clear the filter.</p>
                    </div>

                    <div class="group-list" id="permissionGroupsContainer">
                        @foreach ($data['permissions'] as $groupname => $permissionGroup)
                            @php
                                $groupSlug = \Illuminate\Support\Str::slug($groupname);
                            @endphp

                            <div class="permission-group expanded"
                                 data-group
                                 data-group-slug="{{ $groupSlug }}"
                                 data-group-name="{{ strtolower($groupname) }}">

                                <button type="button"
                                        class="group-header-btn"
                                        data-group-toggle="{{ $groupSlug }}">
                                    <div class="group-main">
                                        <div class="group-title-row">
                                            <h3 class="group-title">{{ $groupname }}</h3>
                                            <span class="group-meta-pill">
                                                <i class="fa-regular fa-folder"></i>
                                                Group
                                            </span>
                                        </div>
                                        <div class="group-subtitle" id="groupSubtitle-{{ $groupSlug }}">
                                            0 of 0 selected
                                        </div>
                                    </div>

                                    <div class="group-right">
                                        <span class="group-count" id="groupCount-{{ $groupSlug }}">0 / 0</span>
                                        <i class="fa-solid fa-chevron-down group-chevron"></i>
                                    </div>
                                </button>

                                <div class="group-body" id="groupBody-{{ $groupSlug }}">
                                    <div class="group-toolbar">
                                        <label class="checkbox-inline mb-0" for="select-group-{{ $groupSlug }}">
                                            <input type="checkbox"
                                                   class="group-select-all"
                                                   id="select-group-{{ $groupSlug }}"
                                                   data-group-slug="{{ $groupSlug }}">
                                            <span>Select all in {{ $groupname }}</span>
                                        </label>

                                        <div class="group-helper-text" id="groupHelper-{{ $groupSlug }}">
                                            0 selected
                                        </div>
                                    </div>

                                    <div class="permission-options">
                                        @foreach ($permissionGroup as $permission)
                                            <label class="permission-option permission-item"
                                                   data-permission-item
                                                   data-group-slug="{{ $groupSlug }}"
                                                   data-permission-name="{{ strtolower($permission->name) }}">
                                                <input type="checkbox"
                                                       class="permission-checkbox"
                                                       name="permission_id[]"
                                                       value="{{ $permission->id }}"
                                                       data-group-slug="{{ $groupSlug }}"
                                                       {{ in_array($permission->id, $data['roleHasPermissions']) ? 'checked' : '' }}>

                                                <span class="permission-pill">
                                                    <span class="permission-pill-text">
                                                        <span class="permission-pill-name">{{ $permission->name }}</span>
                                                    </span>
                                                    <span class="permission-pill-state">
                                                        <i class="fa-solid fa-check"></i>
                                                    </span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Actions --}}
                <div class="action-bar">
                    <div class="action-copy">
                        <p class="action-title">Actions</p>
                        <p class="action-subtitle">
                            Selected permissions:
                            <strong id="selectedSummary">0</strong>
                        </p>
                    </div>

                    <div class="action-buttons">
                        <span class="selection-badge">
                            <i class="fa-solid fa-check-double"></i>
                            <span><span id="saveCountBadge">0</span> selected</span>
                        </span>

                        <a href="{{ route('role.index') }}" class="btn-neutral">
                            Cancel
                        </a>

                        <button type="submit" class="amd-btn amd-btn-primary amd-btn-sm">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Save Permissions</span>
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const masterSelectAll = document.getElementById('masterSelectAll');
            const groupSelectAlls = document.querySelectorAll('.group-select-all');
            const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
            const groupCards = document.querySelectorAll('[data-group]');
            const searchInput = document.getElementById('permissionSearch');
            const clearSearchBtn = document.getElementById('clearSearch');
            const noResults = document.getElementById('noResults');
            const expandCollapseAllBtn = document.getElementById('expandCollapseAll');

            const statTotal = document.getElementById('statTotal');
            const statAssigned = document.getElementById('statAssigned');
            const statUnassigned = document.getElementById('statUnassigned');
            const saveCountBadge = document.getElementById('saveCountBadge');
            const selectedSummary = document.getElementById('selectedSummary');

            let allExpanded = true;

            function getCheckedCount() {
                return Array.from(permissionCheckboxes).filter(cb => cb.checked).length;
            }

            function updateStats() {
                const total = permissionCheckboxes.length;
                const assigned = getCheckedCount();
                const unassigned = total - assigned;

                statTotal.textContent = total;
                statAssigned.textContent = assigned;
                statUnassigned.textContent = unassigned;
                saveCountBadge.textContent = assigned;
                selectedSummary.textContent = assigned;
            }

            function updateMasterCheckbox() {
                const total = permissionCheckboxes.length;
                const checked = getCheckedCount();

                if (checked === 0) {
                    masterSelectAll.checked = false;
                    masterSelectAll.indeterminate = false;
                } else if (checked === total) {
                    masterSelectAll.checked = true;
                    masterSelectAll.indeterminate = false;
                } else {
                    masterSelectAll.checked = false;
                    masterSelectAll.indeterminate = true;
                }
            }

            function updateGroupState(groupSlug) {
                const groupCheckbox = document.getElementById(`select-group-${groupSlug}`);
                const groupItems = document.querySelectorAll(`.permission-checkbox[data-group-slug="${groupSlug}"]`);
                const checked = Array.from(groupItems).filter(cb => cb.checked).length;
                const total = groupItems.length;

                const countEl = document.getElementById(`groupCount-${groupSlug}`);
                const subtitleEl = document.getElementById(`groupSubtitle-${groupSlug}`);
                const helperEl = document.getElementById(`groupHelper-${groupSlug}`);

                if (countEl) countEl.textContent = `${checked} / ${total}`;
                if (subtitleEl) subtitleEl.textContent = `${checked} of ${total} selected`;
                if (helperEl) helperEl.textContent = `${checked} selected`;

                if (!groupCheckbox) return;

                if (checked === 0) {
                    groupCheckbox.checked = false;
                    groupCheckbox.indeterminate = false;
                } else if (checked === total) {
                    groupCheckbox.checked = true;
                    groupCheckbox.indeterminate = false;
                } else {
                    groupCheckbox.checked = false;
                    groupCheckbox.indeterminate = true;
                }
            }

            function refreshAllStates() {
                groupSelectAlls.forEach(groupCb => {
                    updateGroupState(groupCb.dataset.groupSlug);
                });

                updateMasterCheckbox();
                updateStats();
            }

            function setGroupExpanded(groupSlug, expanded) {
                const group = document.querySelector(`[data-group-slug="${groupSlug}"]`);
                if (!group) return;
                group.classList.toggle('expanded', expanded);
            }

            function applySearch() {
                const term = searchInput.value.toLowerCase().trim();
                clearSearchBtn.style.display = term ? 'inline-flex' : 'none';

                let visibleGroupCount = 0;

                groupCards.forEach(group => {
                    const groupName = group.dataset.groupName || '';
                    const items = group.querySelectorAll('[data-permission-item]');
                    let visibleItems = 0;

                    items.forEach(item => {
                        const permissionName = item.dataset.permissionName || '';
                        const match = !term || permissionName.includes(term) || groupName.includes(term);
                        item.style.display = match ? '' : 'none';
                        if (match) visibleItems++;
                    });

                    const shouldShowGroup = visibleItems > 0;
                    group.classList.toggle('hidden-by-search', !shouldShowGroup);

                    if (shouldShowGroup) {
                        visibleGroupCount++;
                        if (term) group.classList.add('expanded');
                    }
                });

                noResults.style.display = visibleGroupCount === 0 ? 'block' : 'none';
            }

            permissionCheckboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    updateGroupState(this.dataset.groupSlug);
                    updateMasterCheckbox();
                    updateStats();
                });
            });

            groupSelectAlls.forEach(groupCb => {
                groupCb.addEventListener('change', function () {
                    const slug = this.dataset.groupSlug;
                    const checked = this.checked;

                    document.querySelectorAll(`.permission-checkbox[data-group-slug="${slug}"]`).forEach(cb => {
                        cb.checked = checked;
                    });

                    updateGroupState(slug);
                    updateMasterCheckbox();
                    updateStats();
                });
            });

            masterSelectAll.addEventListener('change', function () {
                const checked = this.checked;

                permissionCheckboxes.forEach(cb => {
                    cb.checked = checked;
                });

                refreshAllStates();
            });

            document.querySelectorAll('[data-group-toggle]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const slug = this.dataset.groupToggle;
                    const group = document.querySelector(`[data-group-slug="${slug}"]`);
                    if (!group) return;

                    group.classList.toggle('expanded');
                });
            });

            expandCollapseAllBtn.addEventListener('click', function () {
                allExpanded = !allExpanded;

                groupCards.forEach(group => {
                    if (!group.classList.contains('hidden-by-search')) {
                        group.classList.toggle('expanded', allExpanded);
                    }
                });

                this.querySelector('span').textContent = allExpanded ? 'Collapse all' : 'Expand all';
            });

            searchInput.addEventListener('input', applySearch);

            clearSearchBtn.addEventListener('click', function () {
                searchInput.value = '';
                applySearch();
                searchInput.focus();
            });

            document.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'f') {
                    if (document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
                        e.preventDefault();
                        searchInput.focus();
                    }
                }

                if (e.key === 'Escape' && document.activeElement === searchInput) {
                    searchInput.value = '';
                    applySearch();
                    searchInput.blur();
                }
            });

            refreshAllStates();
            applySearch();
        });
    </script>
@endsection
