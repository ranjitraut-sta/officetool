@extends('admin.main.app')
@section('content')
    <style>
        :root {
            --primary-color: var(--amd-primary-color);
            --primary-light: #3b82f6;
            --primary-dark: #1e40af;
            --secondary-color: #6b7280;
            --success-color: #059669;
            --danger-color: #dc2626;
            --warning-color: #d97706;
            --bg-primary: #ffffff;
            --bg-secondary: #f9fafb;
            --bg-tertiary: #f3f4f6;
            --border-color: #e5e7eb;
            --border-light: #f0f0f0;
            --text-primary: #111827;
            --text-secondary: #6b7280;
            --text-tertiary: #9ca3af;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.03);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            color: var(--text-primary);
        }

        #image-edit-modal,
        #media-modal,
        #add-category-modal {
            z-index: 9999;
        }

        .media-library {
            min-height: 100vh;
            background: var(--bg-secondary);
        }

        /* ============ TOOLBAR ============ */
        .media-toolbar {
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            padding: 20px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .media-filters {
            display: flex;
            gap: 12px;
            align-items: center;
            flex: 1;
            flex-wrap: wrap;
        }

        .media-search {
            position: relative;
            flex: 0 1 300px;
        }

        .media-search input {
            padding: 10px 14px 10px 38px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            width: 100%;
            font-size: 14px;
            background: var(--bg-secondary);
            transition: all 0.2s ease;
        }

        .media-search::before {
            content: '🔍';
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
        }

        .media-search input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: var(--bg-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .media-type-filter select,
        #upload-category {
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-primary);
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .media-type-filter select:hover,
        #upload-category:hover {
            border-color: var(--primary-color);
            background: var(--bg-secondary);
        }

        .media-type-filter select:focus,
        #upload-category:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .upload-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .upload-btn:hover {
            background: var(--primary-dark);
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        /* ============ VIEW SWITCH ============ */
        .view-switch {
            display: flex;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
            background: var(--bg-secondary);
        }

        .view-switch button {
            background: transparent;
            border: none;
            padding: 10px 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .view-switch button:hover {
            background: var(--bg-tertiary);
            color: var(--primary-color);
        }

        .view-switch button.current {
            background: var(--primary-color);
            color: white;
        }

        /* ============ BULK ACTIONS ============ */
        .bulk-actions {
            display: none;
            background: var(--bg-primary);
            padding: 16px 30px;
            border-bottom: 1px solid var(--border-color);
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-sm);
            animation: slideDown 0.3s ease;
        }

        .bulk-actions.show {
            display: flex;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .selected-count {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 14px;
            white-space: nowrap;
        }

        .bulk-delete-btn {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s ease;
        }

        .bulk-delete-btn:hover {
            background: #b91c1c;
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        /* ============ CONTENT AREA ============ */
        .media-content {
            padding: 30px;
        }

        /* ============ UPLOAD AREA ============ */
        .media-media-upload-area {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            padding: 50px 40px;
            text-align: center;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            color: var(--text-primary);
        }

        .media-media-upload-area.dragover {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            transform: scale(1.01);
            box-shadow: var(--shadow-lg);
        }

        .upload-zone {
            position: relative;
            z-index: 2;
        }

        .upload-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .upload-text {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-primary);
        }

        .upload-subtext {
            font-size: 0.95rem;
            margin-bottom: 25px;
            color: var(--text-secondary);
        }

        .upload-browse-btn {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
            font-size: 14px;
            cursor: pointer;
        }

        .upload-browse-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
            text-decoration: none;
        }

        .upload-formats {
            margin-top: 20px;
            font-size: 0.85rem;
            color: var(--text-tertiary);
        }

        .close-upload {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            width: 40px;
            height: 40px;
            font-size: 20px;
            cursor: pointer;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            z-index: 3;
        }

        .close-upload:hover {
            background: var(--bg-tertiary);
            border-color: var(--text-secondary);
        }

        /* ============ MEDIA GRID ============ */
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .media-item {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--bg-primary);
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .media-item:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-md);
            transform: translateY(-3px);
        }

        .media-item.selected {
            border-color: var(--primary-color);
            background: #f0f9ff;
        }

        .media-thumbnail {
            width: 100%;
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-tertiary);
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }

        .media-thumbnail img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .media-item:hover .media-thumbnail img {
            transform: scale(1.05);
        }

        .media-thumbnail .file-icon {
            font-size: 3rem;
            color: var(--primary-color);
            opacity: 0.4;
        }

        .media-info {
            padding: 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .media-title {
            font-size: 13px;
            font-weight: 600;
            margin: 0 0 6px 0;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .media-meta {
            font-size: 11px;
            color: var(--text-tertiary);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .media-checkbox {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--primary-color);
        }

        /* ============ INFO ICON (NEW - always visible on top right) ============ */
        .media-info-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 3;
            width: 26px;
            height: 26px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid var(--border-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-primary);
            font-size: 13px;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-sm);
        }

        .media-info-icon:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: scale(1.05);
        }

        /* ============ MEDIA LIST ============ */
        .media-list {
            margin-top: 20px;
        }

        .media-list-item {
            display: flex;
            align-items: center;
            padding: 14px;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-sm);
            position: relative;
        }

        .media-list-item:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-color);
        }

        .media-list-item.selected {
            background: #f0f9ff;
            border-color: var(--primary-color);
        }

        .media-list-thumbnail {
            width: 70px;
            height: 70px;
            margin-right: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-tertiary);
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            position: relative;
        }

        .media-list-thumbnail img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }

        .media-list-info {
            flex: 1;
        }

        .media-list-title {
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
            color: var(--text-primary);
        }

        .media-list-meta {
            font-size: 12px;
            color: var(--text-tertiary);
        }

        .media-container.list-view .media-grid {
            display: none;
        }

        .media-container.grid-view .media-list {
            display: none;
        }

        /* Smaller info icon for list view */
        .media-list-item .media-info-icon {
            width: 22px;
            height: 22px;
            font-size: 11px;
            top: 8px;
            right: 8px;
        }

        /* ============ MODAL ============ */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: flex;
            align-items: stretch;
            justify-content: center;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: var(--bg-primary);
            width: 100%;
            height: 100%;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px 30px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--bg-secondary);
            flex-shrink: 0;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .modal-nav {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-btn,
        .copy-url-btn {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 9px 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 13px;
        }

        .nav-btn:hover:not(:disabled),
        .copy-url-btn:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-1px);
        }

        .nav-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .modal-close {
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            font-size: 20px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            color: var(--text-primary);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            background: var(--danger-color);
            border-color: var(--danger-color);
            color: white;
        }

        .modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
        }

        /* ============ FORM ELEMENTS ============ */
        .select-mode-toggle-button {
            background: var(--bg-secondary) !important;
            border: 1px solid var(--border-color) !important;
            padding: 10px 16px !important;
            border-radius: 8px !important;
            cursor: pointer !important;
            font-size: 13px !important;
            color: var(--text-primary) !important;
            font-weight: 600 !important;
            transition: all 0.2s ease !important;
        }

        .select-mode-toggle-button:hover {
            background: var(--bg-tertiary) !important;
            border-color: var(--primary-color) !important;
        }

        .select-mode-toggle-button.active {
            background: var(--primary-color) !important;
            color: white !important;
            border-color: var(--primary-color) !important;
            box-shadow: var(--shadow-md) !important;
        }

        .bulk-select-options {
            display: none;
            gap: 10px;
            align-items: center;
        }

        .bulk-select-options.show {
            display: flex;
            animation: slideDown 0.3s ease;
        }

        .bulk-select-btn {
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 9px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .bulk-select-btn:hover {
            background: var(--bg-secondary);
            border-color: var(--primary-color);
        }

        .bulk-select-btn.primary {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .bulk-select-btn.primary:hover {
            background: var(--primary-dark);
        }

        .bulk-select-btn.secondary {
            background: var(--text-secondary);
            color: white;
            border-color: var(--text-secondary);
        }

        .bulk-select-btn.secondary:hover {
            background: var(--text-primary);
        }

        /* ============ EMPTY STATE ============ */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: var(--text-tertiary);
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--text-primary);
        }

        .empty-state p {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* ============ PROGRESS BAR ============ */
        .upload-progress {
            padding: 40px;
            text-align: center;
        }

        .upload-progress h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--text-primary);
        }

        .progress-container {
            background: var(--bg-tertiary);
            border-radius: 8px;
            padding: 4px;
            margin-bottom: 12px;
            overflow: hidden;
        }

        .progress-bar {
            background: var(--primary-color);
            height: 24px;
            border-radius: 6px;
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 11px;
            font-weight: 700;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 768px) {
            .media-toolbar {
                flex-direction: column;
                gap: 12px;
            }

            .media-filters {
                width: 100%;
                flex-direction: column;
            }

            .media-search {
                flex: 1;
                min-width: 100%;
            }

            .media-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 12px;
            }

            .modal-body {
                padding: 20px;
            }
        }

        /* ============ SCROLLBAR ============ */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-secondary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-color);
        }
    </style>
    <div class="media-library">
        <!-- Toolbar -->
        <div class="media-toolbar">
            <div class="media-filters">
                <div class="media-type-filter">
                    <select id="media-category-filter">
                        <option value="all" selected>All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="media-type-filter">
                    <select id="media-type-filter">
                        <option value="all">All media</option>
                        <option value="image">Images</option>
                        <option value="video">Videos</option>
                        <option value="audio">Audio</option>
                        <option value="document">Documents</option>
                    </select>
                </div>
                <div class="media-search">
                    <input type="text" id="media-search" placeholder="Search media..." value="{{ request('search') }}">
                </div>
                <div class="bulk-select-toggle">
                    <a href="{{ route('media-library.index') }}" type="button" class="btn btn-danger text-decoration-none">
                        <i class="fas fa-times"></i> Reset Filters
                    </a>
                </div>

            </div>
            <div class="view-switch">
                <button class="view-grid current" id="view-switch-grid" onclick="switchView('grid')" title="Grid view">
                    <i class="fas fa-th"></i>
                </button>
                <button class="view-list" id="view-switch-list" onclick="switchView('list')" title="List view">
                    <i class="fas fa-list"></i>
                </button>
            </div>
            <button class="upload-btn" onclick="showUploadArea()">
                <i class="fas fa-upload"></i> Add New
            </button>
        </div>
        <!-- Bulk Actions -->
        <div class="bulk-actions" id="bulk-actions">
            <span class="selected-count" id="selected-count">0 items selected</span>
            <div style="display: flex; gap: 8px; align-items: center; margin-left: auto;">
                <select id="bulk-move-category"
                    style="padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px;">
                    <option value="">Move to Category...</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->title }}</option>
                    @endforeach
                </select>
                <button class="upload-btn" onclick="bulkMoveToCategory()"
                    style="margin: 0; background: var(--success-color); font-size: 13px; padding: 8px 12px;">
                    Move
                </button>
                <button class="bulk-delete-btn" onclick="bulkDelete()" style="margin: 0;">
                    <i class="fas fa-trash"></i>
                </button>
                <button type="button" class="bulk-select-btn secondary" onclick="selectNone()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <!-- Content -->
        <div class="media-content">
            <!-- Upload Area -->
            <div class="media-media-upload-area" id="media-media-upload-area" style="display: none;">
                <button class="close-upload" onclick="hideUploadArea()">&times;</button>
                <div class="upload-zone">
                    <div style="margin-bottom: 25px; max-width: 350px; margin-left: auto; margin-right: auto;">
                        <div style="display: flex; gap: 8px;">
                            <select id="upload-category" style="font-size: 13px;">
                                <option value="">Select Category (Optional)</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                                @endforeach
                            </select>
                            <button type="button" onclick="showAddCategoryModal()"
                                style="background: var(--bg-tertiary); border: 1px solid var(--border-color); padding: 10px 14px; border-radius: 8px; cursor: pointer; white-space: nowrap; color: var(--text-primary); font-weight: 600; font-size: 13px;">
                                <i class="fas fa-plus"></i> New
                            </button>
                        </div>
                    </div>
                    <div class="upload-icon">📁</div>
                    <div class="upload-text">Drop your files here</div>
                    <div class="upload-subtext">or click to browse</div>
                    <a href="#" class="upload-browse-btn"
                        onclick="event.preventDefault(); document.getElementById('file-upload').click();">
                        <i class="fas fa-folder-open"></i> Browse Files
                    </a>
                    <div class="upload-formats">
                        Images, Videos, Audio, Documents (Max 10MB each)
                    </div>
                </div>
            </div>
            <!-- Media Grid/List -->
            <div id="media-container" class="media-container grid-view">
                @include('medialibarary::media-library.partials.grid', ['mediaItems' => $mediaItems])
            </div>
        </div>
    </div>
    <!-- Hidden file input -->
    <input type="file" id="file-upload" multiple style="display: none;">
    <!-- Media Details Modal -->
    <div id="media-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-nav">
                    <button class="nav-btn" id="prev-media" onclick="navigateMedia('prev')">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <h3>Details</h3>
                    <button class="nav-btn" id="next-media" onclick="navigateMedia('next')">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                <div class="modal-actions">
                    <button class="copy-url-btn" onclick="copyMediaUrl()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                    <button class="modal-close" onclick="closeMediaModal()">&times;</button>
                </div>
            </div>
            <div class="modal-body" id="media-modal-content"></div>
        </div>
    </div>
    <!-- Image Edit Modal -->
    <div id="image-edit-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Image</h3>
                <button class="modal-close" onclick="closeImageEditModal()">&times;</button>
            </div>
            <div class="modal-body" id="image-edit-content"></div>
        </div>
    </div>
    <!-- Add Category Modal -->
    <div id="add-category-modal" class="modal" style="display: none;">
        <div class="modal-content" style="width: 500px; height: auto; margin: 100px auto; border-radius: 10px;">
            <div class="modal-header">
                <h3>Add New Category</h3>
                <button class="modal-close" onclick="closeAddCategoryModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="add-category-form" onsubmit="addCategory(event)">
                    <div style="margin-bottom: 20px;">
                        <label
                            style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary); font-size: 14px;">Category
                            Name</label>
                        <input type="text" id="category-title" required
                            style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: all 0.2s ease;"
                            onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 3px rgba(37, 99, 235, 0.1)'"
                            onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none'">
                    </div>
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button type="button" onclick="closeAddCategoryModal()"
                            style="background: var(--bg-tertiary); border: 1px solid var(--border-color); padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; color: var(--text-primary);">
                            Cancel
                        </button>
                        <button type="submit"
                            style="background: var(--primary-color); color: white; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            Add Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        if (typeof selectedItems === 'undefined') {
            var selectedItems = new Set();
        }
        if (typeof currentMediaId === 'undefined') {
            var currentMediaId = null;
        }
        if (typeof mediaList === 'undefined') {
            var mediaList = [];
        }
        if (typeof bulkSelectMode === 'undefined') {
            var bulkSelectMode = false;
        }

        $(document).ready(function() {
            initializeUpload();
            initializeSearch();
            initializeSelection();
            initializeViewState();
            addInfoIcons(); // Add info icons on initial load
        });

        function initializeViewState() {
            const savedView = localStorage.getItem('media-library-view') || 'grid';
            const container = $('#media-container');
            const gridBtn = $('#view-switch-grid');
            const listBtn = $('#view-switch-list');
            if (savedView === 'list') {
                container.removeClass('grid-view').addClass('list-view');
                listBtn.addClass('current');
                gridBtn.removeClass('current');
                loadView('list');
            }
        }

        function initializeUpload() {
            const uploadArea = document.getElementById('media-media-upload-area');
            const fileInput = document.getElementById('file-upload');
            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });
            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('dragover');
            });
            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                uploadFiles(e.dataTransfer.files);
            });
            fileInput.addEventListener('change', (e) => {
                uploadFiles(e.target.files);
            });
        }

        let isUploading = false;
        async function uploadFiles(files) {
            if (isUploading || files.length === 0) return;
            isUploading = true;
            const uploadArea = document.getElementById('media-media-upload-area');
            const originalContent = uploadArea.innerHTML;
            try {
                for (let file of files) {
                    await uploadFileWithChunks(file, uploadArea);
                }
                uploadArea.innerHTML = originalContent;
                alert('All files uploaded successfully!');
                hideUploadArea();
                location.reload();
            } catch (error) {
                uploadArea.innerHTML = originalContent;
                alert('Upload failed: ' + error.message);
            } finally {
                isUploading = false;
            }
        }

        async function uploadFileWithChunks(file, uploadArea) {
            const CHUNK_SIZE = 1024 * 1024;
            const totalChunks = Math.ceil(file.size / CHUNK_SIZE);
            const fileId = Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                const start = chunkIndex * CHUNK_SIZE;
                const end = Math.min(start + CHUNK_SIZE, file.size);
                const chunk = file.slice(start, end);
                const formData = new FormData();
                formData.append('chunk', chunk);
                formData.append('chunkIndex', chunkIndex);
                formData.append('totalChunks', totalChunks);
                formData.append('fileId', fileId);
                formData.append('fileName', file.name);
                formData.append('fileSize', file.size);
                formData.append('mimeType', file.type);
                const categoryId = document.getElementById('upload-category')?.value;
                if (categoryId) {
                    formData.append('media_library_category_id', categoryId);
                }
                const progress = Math.round(((chunkIndex + 1) / totalChunks) * 100);
                const uploadChunkUrl = "{{ route('media-library.upload-chunk') }}";
                uploadArea.innerHTML = `
                    <div class="upload-progress">
                        <h3>Uploading ${file.name}</h3>
                        <div class="progress-container">
                            <div class="progress-bar" style="width: ${progress}%;">${progress}%</div>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-secondary);">
                            <span>Chunk ${chunkIndex + 1} of ${totalChunks}</span>
                            <span>${(file.size / 1024 / 1024).toFixed(1)} MB</span>
                        </div>
                    </div>
                `;
                let retries = 3;
                while (retries > 0) {
                    try {
                        await new Promise((resolve, reject) => {
                            $.ajax({
                                url: uploadChunkUrl,
                                method: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                timeout: 30000,
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: resolve,
                                error: (xhr) => reject(new Error(xhr.responseJSON?.message ||
                                    'Upload failed'))
                            });
                        });
                        break;
                    } catch (error) {
                        retries--;
                        if (retries === 0) throw error;
                        await new Promise(resolve => setTimeout(resolve, 1000));
                    }
                }
            }
        }

        function initializeSearch() {
            let searchTimeout;
            $('#media-search').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    filterMedia();
                }, 500);
            });
            $('#media-type-filter').on('change', function() {
                filterMedia();
            });
            $('#media-category-filter').on('change', function() {
                filterMedia();
            });
        }

        function filterMedia() {
            const search = $('#media-search').val();
            const type = $('#media-type-filter').val();
            const category = $('#media-category-filter').val();
            const currentView = localStorage.getItem('media-library-view') || 'grid';
            $.ajax({
                url: '{{ route('media-library.index') }}',
                data: {
                    search,
                    type,
                    category,
                    view: currentView
                },
                success: function(response) {
                    if (response.success) {
                        $('#media-container').html(response.html);
                        selectedItems.clear();
                        updateBulkActions();
                        addInfoIcons(); // Re-add info icons after filter
                    }
                }
            });
        }

        function initializeSelection() {
            $(document).on('change', '.media-checkbox', function() {
                const itemId = $(this).data('id');
                const mediaItem = $(this).closest('.media-item, .media-list-item');
                if (this.checked) {
                    selectedItems.add(itemId);
                    mediaItem.addClass('selected');
                } else {
                    selectedItems.delete(itemId);
                    mediaItem.removeClass('selected');
                }
                updateBulkActions();
            });

            // Updated click handler: clicking the card toggles checkbox (easy multi-select)
            // Info icon click is handled separately and stops propagation
            $(document).on('click', '.media-item, .media-list-item', function(e) {
                if ($(e.target).is('.media-checkbox') || $(e.target).closest('.media-info-icon').length > 0) {
                    return;
                }
                const checkbox = $(this).find('.media-checkbox');
                if (checkbox.length) {
                    checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
                }
            });

            // Double-click removed - now use the small info icon (top-right) to open details
            // $(document).on('dblclick', '.media-item, .media-list-item', function(e) { ... });
        }

        function updateBulkActions() {
            const count = selectedItems.size;
            $('#selected-count').text(count + ' item' + (count !== 1 ? 's' : '') + ' selected');
            if (count > 0) {
                $('#bulk-actions').addClass('show');
            } else {
                $('#bulk-actions').removeClass('show');
            }
        }

        function showMediaDetails(id) {
            currentMediaId = parseInt(id);
            mediaList = [];
            $('.media-item, .media-list-item').each(function() {
                const itemId = $(this).find('.media-checkbox').data('id');
                if (itemId) mediaList.push(parseInt(itemId));
            });
            $.ajax({
                url: '{{ route('media-library.details', ':id') }}'.replace(':id', id),
                cache: false,
                headers: {
                    'Cache-Control': 'no-cache, no-store, must-revalidate',
                    'Pragma': 'no-cache',
                    'Expires': '0'
                },
                success: function(html) {
                    $('#media-modal-content').html(html);
                    updateNavigationButtons();
                    $('#media-modal').show();
                },
                error: function() {
                    alert('Failed to load media details');
                }
            });
        }

        function closeMediaModal() {
            $('#media-modal').hide();
        }

        function showUploadArea() {
            $('#media-media-upload-area').slideDown(300);
        }

        function hideUploadArea() {
            $('#media-media-upload-area').slideUp(300);
        }

        function updateNavigationButtons() {
            const currentIndex = mediaList.indexOf(currentMediaId);
            $('#prev-media').prop('disabled', currentIndex <= 0);
            $('#next-media').prop('disabled', currentIndex >= mediaList.length - 1);
        }

        function navigateMedia(direction) {
            const currentIndex = mediaList.indexOf(currentMediaId);
            let newIndex;
            if (direction === 'prev' && currentIndex > 0) {
                newIndex = currentIndex - 1;
            } else if (direction === 'next' && currentIndex < mediaList.length - 1) {
                newIndex = currentIndex + 1;
            } else {
                return;
            }
            const newMediaId = mediaList[newIndex];
            showMediaDetails(newMediaId);
        }

        function copyMediaUrl() {
            $.ajax({
                url: '{{ route('media-library.show', ':id') }}'.replace(':id', currentMediaId),
                success: function(media) {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(media.url).then(function() {
                            showCopySuccess();
                        }).catch(function() {
                            fallbackCopyToClipboard(media.url);
                        });
                    } else {
                        fallbackCopyToClipboard(media.url);
                    }
                }
            });
        }

        function showCopySuccess() {
            const btn = $('.copy-url-btn');
            const originalHtml = btn.html();
            btn.html('<i class="fas fa-check"></i> Copied').css('background', 'var(--success-color)');
            setTimeout(() => {
                btn.html(originalHtml).css('background', '');
            }, 1500);
        }

        function fallbackCopyToClipboard(text) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                const successful = document.execCommand('copy');
                if (successful) {
                    showCopySuccess();
                } else {
                    alert('Failed to copy URL');
                }
            } catch (err) {
                alert('Failed to copy URL');
            }
            document.body.removeChild(textArea);
        }

        function editImage(id) {
            $.ajax({
                url: '{{ route('media-library.edit-image', ':id') }}'.replace(':id', id),
                success: function(html) {
                    $('#image-edit-content').html(html);
                    $('#image-edit-modal').show();
                },
                error: function() {
                    alert('Failed to load image editor');
                }
            });
        }

        function closeImageEditModal() {
            if (window.modalCropper) {
                window.modalCropper.destroy();
                window.modalCropper = null;
            }
            $('#image-edit-modal').hide();
            $('#image-edit-content').empty();
        }

        function updateAttachmentImage(mediaId, newMediaId) {
            if (newMediaId) {
                closeMediaModal();
                setTimeout(() => {
                    showMediaDetails(newMediaId);
                    filterMedia();
                }, 300);
            } else {
                const modalContent = $('#media-modal-content');
                modalContent.css('opacity', '0.7');
                $.ajax({
                    url: '{{ route('media-library.details', ':id') }}'.replace(':id', mediaId),
                    success: function(html) {
                        modalContent.html(html).css('opacity', '1');
                    },
                    error: function() {
                        modalContent.css('opacity', '1');
                    }
                });
            }
        }

        function loadPaginationPage(url) {
            const search = $('#media-search').val();
            const type = $('#media-type-filter').val();
            const currentView = localStorage.getItem('media-library-view') || 'grid';
            const urlObj = new URL(url);
            urlObj.searchParams.set('view', currentView);
            if (search) urlObj.searchParams.set('search', search);
            if (type && type !== 'all') urlObj.searchParams.set('type', type);
            $.ajax({
                url: urlObj.toString(),
                success: function(response) {
                    if (response.success) {
                        $('#media-container').html(response.html);
                        selectedItems.clear();
                        updateBulkActions();
                        addInfoIcons(); // Re-add info icons after pagination
                    }
                }
            });
        }

        function switchView(view) {
            const container = $('#media-container');
            const gridBtn = $('#view-switch-grid');
            const listBtn = $('#view-switch-list');
            localStorage.setItem('media-library-view', view);
            if (view === 'grid') {
                container.removeClass('list-view').addClass('grid-view');
                gridBtn.addClass('current');
                listBtn.removeClass('current');
                loadView('grid');
            } else {
                container.removeClass('grid-view').addClass('list-view');
                listBtn.addClass('current');
                gridBtn.removeClass('current');
                loadView('list');
            }
        }

        function loadView(view) {
            const search = $('#media-search').val();
            const type = $('#media-type-filter').val();
            $.ajax({
                url: '{{ route('media-library.index') }}',
                data: {
                    search,
                    type,
                    view
                },
                success: function(response) {
                    if (response.success) {
                        $('#media-container').html(response.html);
                        selectedItems.clear();
                        updateBulkActions();
                        addInfoIcons(); // Re-add info icons after view switch
                    }
                }
            });
        }

        $(document).on('submit', '#media-form', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            const formData = new FormData(this);
            $.ajax({
                url: '{{ route('media-library.update', ':id') }}'.replace(':id', id),
                method: 'PUT',
                data: Object.fromEntries(formData),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        closeMediaModal();
                        filterMedia();
                    }
                }
            });
        });

        function deleteMedia(id) {
            if (confirm('Delete this media item?')) {
                $.ajax({
                    url: '{{ route('media-library.destroy', ':id') }}'.replace(':id', id),
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            closeMediaModal();
                            filterMedia();
                        }
                    }
                });
            }
        }

        function bulkDelete() {
            if (selectedItems.size === 0) return;
            if (confirm(`Delete ${selectedItems.size} item(s)?`)) {
                $.ajax({
                    url: '{{ route('media-library.bulk-delete') }}',
                    method: 'DELETE',
                    data: {
                        ids: Array.from(selectedItems)
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            selectedItems.clear();
                            filterMedia();
                        }
                    }
                });
            }
        }

        function selectAll() {
            $('.media-checkbox').each(function() {
                if (!this.checked) {
                    $(this).prop('checked', true).trigger('change');
                }
            });
        }

        function selectNone() {
            $('.media-checkbox').each(function() {
                if (this.checked) {
                    $(this).prop('checked', false).trigger('change');
                }
            });
        }

        function toggleBulkSelectMode() {
            bulkSelectMode = !bulkSelectMode;
            const toggleBtn = $('#bulk-select-toggle');
            const bulkOptions = $('#bulk-select-options');
            if (bulkSelectMode) {
                toggleBtn.addClass('active').text('Cancel');
                bulkOptions.addClass('show');
            } else {
                toggleBtn.removeClass('active').text('Bulk select');
                bulkOptions.removeClass('show');
                selectNone();
            }
        }

        function showAddCategoryModal() {
            $('#add-category-modal').show();
            $('#category-title').val('').focus();
        }

        function closeAddCategoryModal() {
            $('#add-category-modal').hide();
        }

        function addCategory(event) {
            event.preventDefault();
            const title = $('#category-title').val();
            $.ajax({
                url: '{{ route('media-library.categories.store') }}',
                method: 'POST',
                data: {
                    title
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        const select = $('#upload-category');
                        select.append(
                            `<option value="${response.category.id}">${response.category.title}</option>`);
                        select.val(response.category.id);
                        closeAddCategoryModal();
                    }
                },
                error: function() {
                    alert('Failed to add category');
                }
            });
        }

        function bulkMoveToCategory() {
            const categoryId = $('#bulk-move-category').val();
            if (selectedItems.size === 0) {
                Swal.fire('Error', 'Please select at least one item.', 'error');
                return;
            }
            if (!categoryId) {
                Swal.fire('Error', 'Please select a category.', 'error');
                return;
            }
            Swal.fire({
                title: 'Move items?',
                text: `Move ${selectedItems.size} item(s) to the selected category?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: 'var(--success-color)',
                cancelButtonColor: 'var(--danger-color)',
                confirmButtonText: 'Yes, Move'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('media-library.bulk-move') }}',
                        method: 'POST',
                        data: {
                            ids: Array.from(selectedItems),
                            category_id: categoryId
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Moved!', response.message, 'success');
                                selectedItems.clear();
                                toggleBulkSelectMode();
                                filterMedia();
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Failed to move items.', 'error');
                        }
                    });
                }
            });
        }

        // ==================== NEW: Add small info icon on top-right of every media item ====================
        function addInfoIcons() {
            // Grid items
            $('.media-item .media-thumbnail').each(function() {
                const $thumb = $(this);
                if ($thumb.find('.media-info-icon').length === 0) {
                    const $item = $thumb.closest('.media-item');
                    const id = $item.find('.media-checkbox').data('id');
                    if (id) {
                        const $icon = $(
                            `<div class="media-info-icon" data-id="${id}"><i class="fas fa-info-circle"></i></div>`
                        );
                        $thumb.append($icon);
                    }
                }
            });

            // List items
            $('.media-list-item .media-list-thumbnail').each(function() {
                const $thumb = $(this);
                if ($thumb.find('.media-info-icon').length === 0) {
                    const $item = $thumb.closest('.media-list-item');
                    const id = $item.find('.media-checkbox').data('id');
                    if (id) {
                        const $icon = $(
                            `<div class="media-info-icon" data-id="${id}"><i class="fas fa-info-circle"></i></div>`
                        );
                        $thumb.append($icon);
                    }
                }
            });
        }

        // Click handler for info icon (delegated - works after AJAX loads too)
        $(document).on('click', '.media-info-icon', function(e) {
            e.stopPropagation(); // Prevent card click from toggling checkbox
            const id = $(this).data('id');
            if (id) {
                showMediaDetails(id);
            }
        });
    </script>
@endpush
