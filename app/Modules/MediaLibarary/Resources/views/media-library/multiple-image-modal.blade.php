<style>
    /* ========== Multiple Image Modal Styles ========== */
    .multiple-media-item {
        border: 2px solid #e1e5e9;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
        background: white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .multiple-media-item:hover {
        border-color: #0073aa;
        box-shadow: 0 2px 8px rgba(0, 115, 170, 0.15);
        transform: translateY(-1px);
    }

    .multiple-media-item:hover .multi-info-btn {
        opacity: 1 !important;
    }

    .multiple-media-item.selected {
        border-color: #0073aa;
        box-shadow: 0 0 0 3px rgba(0, 115, 170, 0.2), 0 2px 8px rgba(0, 115, 170, 0.15);
        transform: translateY(-1px);
    }

    .multiple-media-item.already-selected {
        opacity: 0.5;
        pointer-events: none;
    }

    .multiple-media-thumbnail {
        width: 100%;
        height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        border-bottom: 1px solid #e1e5e9;
        position: relative;
    }

    .multiple-media-thumbnail img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
        border-radius: 4px;
    }

    .multiple-media-info {
        padding: 12px 8px;
        background: white;
        font-size: 13px;
        text-align: center;
        font-weight: 500;
        color: #23282d;
        line-height: 1.3;
        position: relative;
    }

    .multi-info-btn {
        position: absolute !important;
        top: 8px !important;
        right: 8px !important;
        background: rgba(0, 115, 170, 0.95) !important;
        color: white !important;
        border: none !important;
        width: 28px !important;
        height: 28px !important;
        border-radius: 50% !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 14px !important;
        opacity: 0 !important;
        transition: all 0.2s !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3) !important;
        z-index: 10 !important;
    }

    .multi-info-btn:hover {
        background: rgba(0, 115, 170, 1) !important;
        transform: scale(1.1) !important;
    }

    .multi-check-indicator {
        position: absolute;
        top: 8px;
        left: 8px;
        width: 28px;
        height: 28px;
        background: #0073aa;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        z-index: 10;
    }

    .multiple-media-item.selected .multi-check-indicator {
        display: flex;
    }

    .selection-count-badge {
        background: #0073aa;
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .multi-upload-drop-area {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #fafbfc 0%, #f5f7fa 100%);
    }

    .multi-upload-drop-area.dragover {
        border-color: #0073aa;
        background: linear-gradient(135deg, #f0f6fc 0%, #e3f2fd 100%);
        transform: scale(1.01);
    }

    .multi-upload-progress-bar {
        width: 100%;
        height: 6px;
        background: #e1e5e9;
        border-radius: 10px;
        overflow: hidden;
        margin: 16px 0;
    }

    .multi-upload-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #0073aa 0%, #00a0d2 100%);
        transition: width 0.3s ease;
        border-radius: 10px;
    }

    .multi-tab-btn:hover {
        color: #0073aa !important;
        background: rgba(0, 115, 170, 0.05) !important;
    }

    /* ========== Mobile Responsive for Multiple Modal ========== */
    @media (max-width: 768px) {
        #multiple-image-modal .modal-header {
            padding: 14px 16px !important;
        }

        #multiple-image-modal .modal-header h3 {
            font-size: 18px !important;
        }

        #multiple-image-modal .modal-body {
            flex-direction: column !important;
        }

        #multiple-image-modal .multi-media-section {
            flex: 1 !important;
            width: 100% !important;
        }

        #multiple-image-modal .multi-attachment-details {
            display: none !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            z-index: 10001 !important;
            flex: none !important;
            border-left: none !important;
            background: white !important;
        }

        #multiple-image-modal .multi-attachment-details.mobile-active {
            display: flex !important;
        }

        #multiple-media-grid {
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)) !important;
            gap: 10px !important;
            padding-bottom: 20px !important;
        }

        .multiple-media-thumbnail {
            height: 110px !important;
        }

        .multiple-media-info {
            font-size: 11px !important;
            padding: 8px 4px !important;
        }

        .multi-info-btn {
            opacity: 1 !important;
            width: 24px !important;
            height: 24px !important;
            font-size: 12px !important;
        }

        .multi-check-indicator {
            width: 24px !important;
            height: 24px !important;
            font-size: 12px !important;
        }

        #multiple-image-modal .search-filter {
            flex-direction: column !important;
            gap: 8px !important;
            margin-bottom: 16px !important;
        }

        #multiple-image-modal .search-filter select,
        #multiple-image-modal .search-filter input {
            width: 100% !important;
        }

        #multiple-image-modal .multi-media-tabs button {
            padding: 12px 16px !important;
            font-size: 13px !important;
        }

        #library-multiple-tab {
            padding: 16px !important;
        }

        .multi-mobile-details-header {
            display: none !important;
            padding: 14px 16px !important;
            background: white !important;
            border-bottom: 1px solid #e1e5e9 !important;
            align-items: center !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 100 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05) !important;
        }

        .multi-mobile-details-header.show {
            display: flex !important;
        }

        .multi-mobile-back-btn {
            background: none !important;
            border: none !important;
            font-size: 24px !important;
            color: #0073aa !important;
            cursor: pointer !important;
            padding: 4px 8px !important;
            margin-right: 12px !important;
            display: flex !important;
            align-items: center !important;
        }

        .multi-mobile-details-header h4 {
            margin: 0 !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            color: #23282d !important;
        }

        #multi-attachment-details-content {
            padding: 16px !important;
        }

        .multi-attachment-actions {
            padding: 16px !important;
        }

        #multiple-image-modal .modal-footer {
            flex-direction: column !important;
            gap: 12px !important;
            padding: 16px !important;
        }

        #multiple-image-modal .modal-footer>div {
            width: 100% !important;
            flex-direction: column !important;
        }

        #multiple-image-modal .modal-footer button {
            width: 100% !important;
        }
    }

    @media (min-width: 769px) {
        .multi-mobile-details-header {
            display: none !important;
        }
    }
</style>

<!-- Multiple Image Modal -->
<div id="multiple-image-modal" class="modal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; backdrop-filter: blur(2px);">
    <div class="modal-content"
        style="background: white; width: 100%; height: 100%; display: flex; flex-direction: column; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">

        <!-- Header -->
        <div class="modal-header"
            style="padding: 20px 30px; border-bottom: 1px solid #e1e5e9; background: #fff; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 16px;">
                <h3 style="margin: 0; font-size: 20px; font-weight: 600; color: #23282d;">Select Multiple Images</h3>
                <span class="selection-count-badge" id="selection-count-badge">0 selected</span>
            </div>
            <button type="button" class="modal-close" onclick="closeMultipleImageModal()"
                style="background: none; border: none; font-size: 28px; cursor: pointer; color: #666; padding: 5px; border-radius: 3px; transition: all 0.2s;"
                onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='none'">&times;</button>
        </div>

        <!-- Body -->
        <div class="modal-body" style="flex: 1; display: flex; overflow: hidden;">
            <!-- Left Side: Media Library & Upload -->
            <div class="multi-media-section" style="flex: 2; display: flex; flex-direction: column;">
                <!-- Tabs -->
                <div class="multi-media-tabs"
                    style="display: flex; border-bottom: 1px solid #e1e5e9; background: #f9f9f9;">
                    <button type="button" class="multi-tab-btn active" onclick="switchMultipleTab('library')"
                        id="multi-library-tab-btn"
                        style="background: none; border: none; padding: 16px 24px; cursor: pointer; border-bottom: 3px solid #0073aa; font-weight: 600; color: #0073aa; font-size: 14px; transition: all 0.2s;">
                        Media Library
                    </button>
                    <button type="button" class="multi-tab-btn" onclick="switchMultipleTab('upload')"
                        id="multi-upload-tab-btn"
                        style="background: none; border: none; padding: 16px 24px; cursor: pointer; border-bottom: 3px solid transparent; font-weight: 600; color: #666; font-size: 14px; transition: all 0.2s;">
                        Upload Files
                    </button>
                </div>

                <!-- Media Library Tab -->
                <div id="library-multiple-tab" class="tab-content active"
                    style="flex: 1; padding: 24px; overflow-y: auto; background: #fff;">

                    @php
                        $multiCategories = App\Modules\MediaLibarary\Models\MediaLibraryCategory::orderBy(
                            'title',
                        )->get();
                    @endphp

                    <div class="search-filter" style="margin-bottom: 24px; display: flex; gap: 12px;">
                        <select class="form-control" id="multi-media-category-filter"
                            style="padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; background: white; cursor: pointer;">
                            <option value="all" selected>All Categories</option>
                            @foreach ($multiCategories as $category)
                                <option value="{{ $category->id }}">{{ $category->title }}</option>
                            @endforeach
                        </select>
                        <select id="multiple-type-filter"
                            style="padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; background: white; cursor: pointer;">
                            <option value="image" selected>Images Only</option>
                            <option value="all">All media items</option>
                            <option value="video">Videos</option>
                            <option value="audio">Audio</option>
                            <option value="document">Documents</option>
                        </select>
                        <input type="text" id="multiple-search" placeholder="Search media..."
                            style="flex: 1; padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; transition: border-color 0.2s;"
                            onfocus="this.style.borderColor='#0073aa'" onblur="this.style.borderColor='#ddd'">
                    </div>

                    <div id="multiple-media-grid"
                        style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px; max-height: calc(100vh - 350px); overflow-y: auto; padding-right: 8px;">
                    </div>
                </div>

                <!-- Upload Tab -->
                <div id="upload-multiple-tab" class="tab-content" style="display: none; flex: 1; padding: 40px;">
                    <div class="multi-upload-drop-area" id="multiple-upload-area"
                        style="height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 3px dashed #cbd5e0; border-radius: 16px; text-align: center; padding: 60px 40px; position: relative;">
                        <div style="margin-bottom: 24px;">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#0073aa"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                        </div>
                        <h3 style="margin: 0 0 12px 0; font-size: 22px; font-weight: 600; color: #23282d;">Drop files to
                            upload</h3>
                        <p style="margin: 0 0 24px 0; color: #666; font-size: 15px;">or</p>
                        <button type="button" class="select-files-btn"
                            onclick="document.getElementById('multiple-file-input').click()"
                            style="background: linear-gradient(135deg, #0073aa 0%, #005a87 100%); color: white; border: none; padding: 14px 32px; border-radius: 8px; cursor: pointer; font-size: 15px; font-weight: 600; box-shadow: 0 4px 12px rgba(0, 115, 170, 0.3); transition: all 0.3s ease;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0, 115, 170, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0, 115, 170, 0.3)'">
                            <i class="fas fa-folder-open" style="margin-right: 8px;"></i>Select Files
                        </button>
                        <p style="margin: 24px 0 0 0; color: #999; font-size: 13px;">Maximum file size: 50MB •
                            Supported: Images, Videos, Audio, Documents</p>
                        <input type="file" id="multiple-file-input" multiple
                            accept="image/*,video/*,audio/*,.pdf,.doc,.docx" style="display: none;">
                    </div>
                </div>
            </div>

            <!-- Right Side: Attachment Details -->
            <div class="multi-attachment-details" id="multi-attachment-details-panel"
                style="flex: 1; border-left: 1px solid #e1e5e9; background: #f8f9fa; display: flex; flex-direction: column;">

                <!-- Mobile Header -->
                <div class="multi-mobile-details-header" id="multi-mobile-details-header">
                    <button type="button" class="multi-mobile-back-btn" onclick="hideMultiMobileDetails()">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <h4>Attachment Details</h4>
                </div>

                <div id="multi-attachment-details-content"
                    style="flex: 1; padding: 24px; overflow-y: auto; background: #fff; margin: 0;">
                    <div class="no-selection" style="text-align: center; color: #666; padding: 60px 20px;">
                        <i class="fas fa-images fa-4x" style="margin-bottom: 24px; opacity: 0.3; color: #ccc;"></i>
                        <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 500;">No media selected</h4>
                        <p style="margin: 0; font-size: 14px; color: #999;">Click on images to select multiple</p>
                    </div>
                </div>

                <div class="multi-attachment-actions"
                    style="padding: 24px; border-top: 1px solid #e1e5e9; background: white;">
                    <div style="display: flex; gap: 12px;">
                        <button type="button" onclick="clearMultipleSelection()"
                            style="flex: 1; background: #f0f0f0; border: none; padding: 14px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.2s;"
                            onmouseover="this.style.background='#e0e0e0'"
                            onmouseout="this.style.background='#f0f0f0'">
                            Clear
                        </button>
                        <button type="button" id="confirm-multiple-btn" onclick="confirmMultipleSelection()"
                            disabled
                            style="flex: 2; background: #e0e0e0; color: #999; border: none; padding: 14px 16px; border-radius: 6px; cursor: not-allowed; font-weight: 600; font-size: 14px; transition: all 0.2s;">
                            Add Selected (0)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let multipleInputId = null;
    let multipleInputName = null;
    let multipleMaxImages = 10;
    let multipleSelectedImages = [];
    let multipleMediaList = [];
    let multipleCurrentPage = 1;
    let multipleHasMorePages = true;
    let multipleIsLoading = false;
    let multipleViewingMediaId = null;

    // ========== Mobile Helper Functions ==========
    function showMultiMobileDetails() {
        const panel = document.getElementById('multi-attachment-details-panel');
        const header = document.getElementById('multi-mobile-details-header');
        panel.classList.add('mobile-active');
        header.classList.add('show');
    }

    function hideMultiMobileDetails() {
        const panel = document.getElementById('multi-attachment-details-panel');
        const header = document.getElementById('multi-mobile-details-header');
        panel.classList.remove('mobile-active');
        header.classList.remove('show');
    }

    // Get already selected images from the grid
    function getExistingImageIds(inputId) {
        const grid = document.getElementById(inputId + '_grid');
        if (!grid) return [];
        const existingInputs = grid.querySelectorAll('input[type="hidden"]');
        return Array.from(existingInputs).map(input => parseInt(input.value));
    }

    function openMultipleImageModal(inputId, inputName, maxImages = 10) {
        multipleInputId = inputId;
        multipleInputName = inputName;
        multipleMaxImages = maxImages;
        multipleSelectedImages = [];
        multipleCurrentPage = 1;
        multipleHasMorePages = true;
        multipleViewingMediaId = null;

        document.getElementById('multiple-image-modal').style.display = 'block';
        loadMultipleMedia(true);
        initializeMultipleUpload();
        initializeMultipleInfiniteScroll();
        updateMultipleSelectionUI();
        resetMultipleAttachmentDetails();
    }

    function closeMultipleImageModal() {
        document.getElementById('multiple-image-modal').style.display = 'none';
        multipleInputId = null;
        multipleInputName = null;
        multipleSelectedImages = [];
        hideMultiMobileDetails();
    }

    function switchMultipleTab(tab) {
        const libraryBtn = document.getElementById('multi-library-tab-btn');
        const uploadBtn = document.getElementById('multi-upload-tab-btn');
        const libraryTab = document.getElementById('library-multiple-tab');
        const uploadTab = document.getElementById('upload-multiple-tab');

        if (tab === 'library') {
            libraryBtn.style.borderBottomColor = '#0073aa';
            libraryBtn.style.color = '#0073aa';
            uploadBtn.style.borderBottomColor = 'transparent';
            uploadBtn.style.color = '#666';
            libraryTab.style.display = 'block';
            uploadTab.style.display = 'none';
            loadMultipleMedia(true);
        } else {
            uploadBtn.style.borderBottomColor = '#0073aa';
            uploadBtn.style.color = '#0073aa';
            libraryBtn.style.borderBottomColor = 'transparent';
            libraryBtn.style.color = '#666';
            uploadTab.style.display = 'flex';
            libraryTab.style.display = 'none';
        }
    }

    function loadMultipleMedia(reset = true) {
        if (multipleIsLoading) return;

        if (reset) {
            multipleCurrentPage = 1;
            multipleHasMorePages = true;
            multipleMediaList = [];
        }

        if (!multipleHasMorePages) return;

        multipleIsLoading = true;
        const search = document.getElementById('multiple-search').value || '';
        const type = document.getElementById('multiple-type-filter').value || 'image';
        const category = document.getElementById('multi-media-category-filter').value || 'all';

        fetch(`{{ route('media-library.index') }}?selector=true&search=${search}&type=${type}&category=${category}&page=${multipleCurrentPage}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.media && data.media.data) {
                    if (reset) {
                        multipleMediaList = data.media.data;
                    } else {
                        multipleMediaList = [...multipleMediaList, ...data.media.data];
                    }

                    multipleHasMorePages = data.media.current_page < data.media.last_page;
                    multipleCurrentPage++;

                    renderMultipleMedia(multipleMediaList, reset);
                } else {
                    if (reset) {
                        document.getElementById('multiple-media-grid').innerHTML =
                            '<p style="text-align: center; color: #666; padding: 40px;">No media found</p>';
                    }
                }
            })
            .catch(error => {
                console.error('Error loading media:', error);
                if (reset) {
                    document.getElementById('multiple-media-grid').innerHTML =
                        '<p style="text-align: center; color: #666; padding: 40px;">Error loading media</p>';
                }
            })
            .finally(() => {
                multipleIsLoading = false;
            });
    }

    function renderMultipleMedia(mediaItems, reset = true) {
        const grid = document.getElementById('multiple-media-grid');
        const existingIds = getExistingImageIds(multipleInputId);

        if (!mediaItems || mediaItems.length === 0) {
            if (reset) {
                grid.innerHTML = '<p style="text-align: center; color: #666; padding: 40px;">No media items found</p>';
            }
            return;
        }

        let html = '';
        mediaItems.forEach(item => {
            const isSelected = multipleSelectedImages.some(img => img.id === item.id);
            const isExisting = existingIds.includes(item.id);

            const thumbnail = item.file_type === 'image' ?
                `<img src="${item.url}" alt="${item.title}">` :
                `<i class="fas fa-file fa-3x" style="color: #666;"></i>`;

            html += `
            <div class="multiple-media-item ${isSelected ? 'selected' : ''} ${isExisting ? 'already-selected' : ''}"
                 onclick="toggleMultipleSelection(${item.id})"
                 data-id="${item.id}">
                <div class="multiple-media-thumbnail">
                    ${thumbnail}
                    <div class="multi-check-indicator">
                        <i class="fas fa-check"></i>
                    </div>
                    <button type="button" class="multi-info-btn" onclick="event.stopPropagation(); viewMultipleMediaDetails(${item.id})" title="View Details">
                        <i class="fas fa-info"></i>
                    </button>
                    ${isExisting ? '<div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.7); color: white; font-size: 10px; padding: 4px; text-align: center;">Already Added</div>' : ''}
                </div>
                <div class="multiple-media-info">${item.title || 'Untitled'}</div>
            </div>
        `;
        });

        if (reset) {
            grid.innerHTML = html;
        } else {
            grid.innerHTML += html;
        }

        if (multipleHasMorePages && !multipleIsLoading) {
            grid.innerHTML +=
                '<div id="multi-loading-indicator" style="text-align: center; padding: 20px; color: #666; grid-column: 1/-1;">Scroll down to load more...</div>';
        }
    }

    function toggleMultipleSelection(id) {
        const existingIds = getExistingImageIds(multipleInputId);

        // Check if already added
        if (existingIds.includes(id)) return;

        const currentCount = existingIds.length + multipleSelectedImages.length;
        const index = multipleSelectedImages.findIndex(img => img.id === id);

        if (index > -1) {
            // Remove from selection
            multipleSelectedImages.splice(index, 1);
        } else {
            // Check max limit
            if (currentCount >= multipleMaxImages) {
                alert(`Maximum ${multipleMaxImages} images allowed`);
                return;
            }

            // Add to selection
            const media = multipleMediaList.find(item => item.id === id);
            if (media) {
                multipleSelectedImages.push(media);
            }
        }

        // Update UI
        const item = document.querySelector(`#multiple-media-grid [data-id="${id}"]`);
        if (item) {
            item.classList.toggle('selected');
        }

        updateMultipleSelectionUI();
        updateMultipleAttachmentDetails();
    }

    function viewMultipleMediaDetails(id) {
        multipleViewingMediaId = id;
        loadMultipleAttachmentDetails(id);

        // On mobile, automatically open details panel
        if (window.innerWidth <= 768) {
            showMultiMobileDetails();
        }
    }

    function loadMultipleAttachmentDetails(id) {
        const selectedMedia = multipleMediaList.find(item => item.id === id);
        if (!selectedMedia) return;

        const detailsContent = document.getElementById('multi-attachment-details-content');

        const isImage = selectedMedia.file_type === 'image';
        const preview = isImage ?
            `<img src="${selectedMedia.url}" style="max-width: 100%; height: auto; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">` :
            `<div style="padding: 40px; text-align: center; background: #f8f9fa; border-radius: 6px;"><i class="fas fa-file fa-3x" style="color: #666;"></i></div>`;

        const uploadDate = new Date(selectedMedia.created_at).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        const isInSelection = multipleSelectedImages.some(img => img.id === id);

        detailsContent.innerHTML = `
        <div style="margin-bottom: 20px;">
            ${preview}
        </div>

        <div style="margin-bottom: 20px;">
            <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 600; color: #23282d;">${selectedMedia.original_filename || selectedMedia.title}</h4>
            <p style="margin: 0 0 4px 0; font-size: 13px; color: #666;">${uploadDate}</p>
            <p style="margin: 0 0 4px 0; font-size: 13px; color: #666;">${selectedMedia.file_size_formatted || 'Unknown size'}</p>
            ${selectedMedia.metadata && selectedMedia.metadata.width ?
                `<p style="margin: 0 0 4px 0; font-size: 13px; color: #666;">${selectedMedia.metadata.width} × ${selectedMedia.metadata.height} pixels</p>` : ''}
        </div>

        <div style="margin-bottom: 16px;">
            <button type="button" onclick="toggleMultipleSelection(${selectedMedia.id})"
                style="background: ${isInSelection ? '#dc3232' : '#0073aa'}; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 13px; width: 100%;">
                ${isInSelection ? 'Remove from Selection' : 'Add to Selection'}
            </button>
        </div>

        <div>
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 500;">Title</label>
                <input type="text" id="multi-media-title-${selectedMedia.id}" value="${selectedMedia.title || ''}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 500;">Alt Text</label>
                <input type="text" id="multi-media-alt-${selectedMedia.id}" value="${selectedMedia.alt_text || ''}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px;">
            </div>

            <button type="button" onclick="updateMultipleMediaItem(${selectedMedia.id})" style="background: #0073aa; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 13px; width: 100%;">Update Details</button>
        </div>
    `;
    }

    function updateMultipleAttachmentDetails() {
        if (multipleSelectedImages.length === 0) {
            resetMultipleAttachmentDetails();
            return;
        }

        const detailsContent = document.getElementById('multi-attachment-details-content');

        let html = `
        <div style="margin-bottom: 20px;">
            <h4 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 600; color: #23282d;">
                <i class="fas fa-check-circle" style="color: #0073aa; margin-right: 8px;"></i>
                ${multipleSelectedImages.length} image(s) selected
            </h4>
        </div>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
    `;

        multipleSelectedImages.forEach(media => {
            html += `
            <div style="position: relative; aspect-ratio: 1; border-radius: 6px; overflow: hidden; border: 2px solid #0073aa;">
                <img src="${media.url}" style="width: 100%; height: 100%; object-fit: cover;">
                <button type="button" onclick="toggleMultipleSelection(${media.id})"
                    style="position: absolute; top: 4px; right: 4px; background: #dc3232; border: none; color: white; width: 20px; height: 20px; border-radius: 50%; cursor: pointer; font-size: 12px; display: flex; align-items: center; justify-content: center;">
                    ×
                </button>
            </div>
        `;
        });

        html += '</div>';
        detailsContent.innerHTML = html;
    }

    function resetMultipleAttachmentDetails() {
        document.getElementById('multi-attachment-details-content').innerHTML = `
        <div class="no-selection" style="text-align: center; color: #666; padding: 60px 20px;">
            <i class="fas fa-images fa-4x" style="margin-bottom: 24px; opacity: 0.3; color: #ccc;"></i>
            <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 500;">No media selected</h4>
            <p style="margin: 0; font-size: 14px; color: #999;">Click on images to select multiple</p>
        </div>
    `;
    }

    function updateMultipleSelectionUI() {
        const count = multipleSelectedImages.length;
        const badge = document.getElementById('selection-count-badge');
        const btn = document.getElementById('confirm-multiple-btn');

        badge.textContent = `${count} selected`;
        btn.textContent = `Add Selected (${count})`;

        if (count > 0) {
            btn.disabled = false;
            btn.style.background = 'linear-gradient(135deg, #0073aa 0%, #005a87 100%)';
            btn.style.color = 'white';
            btn.style.cursor = 'pointer';
        } else {
            btn.disabled = true;
            btn.style.background = '#e0e0e0';
            btn.style.color = '#999';
            btn.style.cursor = 'not-allowed';
        }
    }

    function clearMultipleSelection() {
        multipleSelectedImages = [];
        document.querySelectorAll('#multiple-media-grid .multiple-media-item.selected').forEach(item => {
            item.classList.remove('selected');
        });
        updateMultipleSelectionUI();
        resetMultipleAttachmentDetails();
    }

    function confirmMultipleSelection() {
        if (!multipleInputId || !multipleInputName || multipleSelectedImages.length === 0) return;

        const grid = document.getElementById(multipleInputId + '_grid');
        const existingCount = grid.querySelectorAll('.selected-image-item').length;

        multipleSelectedImages.forEach((media, index) => {
            const itemIndex = existingCount + index;
            const itemHtml = `
            <div class="selected-image-item" data-index="${itemIndex}"
                 style="position: relative; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; aspect-ratio: 1;">
                <img src="${media.url}" style="width: 100%; height: 100%; object-fit: cover;">
                <input type="hidden" name="${multipleInputName}[]" value="${media.id}">
                <button type="button" class="remove-image-btn" onclick="removeMultipleImage('${multipleInputId}', this)"
                        style="position: absolute; top: 4px; right: 4px; background: #ff4d4f; border: none; color: white; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; font-size: 14px;">×</button>
            </div>
        `;

            grid.insertAdjacentHTML('beforeend', itemHtml);
        });

        updateMultipleCounter(multipleInputId);
        closeMultipleImageModal();
    }

    function removeMultipleImage(inputId, btn) {
        const item = btn.closest('.selected-image-item');
        if (item) {
            item.remove();
            updateMultipleCounter(inputId);
        }
    }

    function updateMultipleCounter(inputId) {
        const grid = document.getElementById(inputId + '_grid');
        const count = grid.querySelectorAll('.selected-image-item').length;
        const counter = document.getElementById(inputId + '_counter');

        if (counter) {
            const max = counter.textContent.split('/')[1];
            counter.textContent = `${count}/${max}`;
        }
    }

    function updateMultipleMediaItem(id) {
        const title = document.getElementById(`multi-media-title-${id}`).value;
        const altText = document.getElementById(`multi-media-alt-${id}`).value;

        fetch(`{{ route('media-library.update', ':id') }}`.replace(':id', id), {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    title: title,
                    alt_text: altText
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Media updated successfully');
                    loadMultipleMedia(true);
                } else {
                    alert('Failed to update media');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to update media');
            });
    }

    // Upload functionality
    function initializeMultipleUpload() {
        const uploadArea = document.getElementById('multiple-upload-area');
        const fileInput = document.getElementById('multiple-file-input');

        // Remove old listeners
        const newUploadArea = uploadArea.cloneNode(true);
        uploadArea.parentNode.replaceChild(newUploadArea, uploadArea);

        const newFileInput = document.getElementById('multiple-file-input');

        newUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            newUploadArea.classList.add('dragover');
        });

        newUploadArea.addEventListener('dragleave', () => {
            newUploadArea.classList.remove('dragover');
        });

        newUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            newUploadArea.classList.remove('dragover');
            uploadMultipleFiles(e.dataTransfer.files);
        });

        newFileInput.addEventListener('change', (e) => {
            uploadMultipleFiles(e.target.files);
        });
    }

    function uploadMultipleFiles(files) {
        if (files.length === 0) return;

        const uploadArea = document.getElementById('multiple-upload-area');
        const originalContent = uploadArea.innerHTML;

        const CHUNK_SIZE = 1024 * 1024;
        let uploadedMedia = [];

        async function uploadFile(file, index) {
            const fileSize = file.size;
            const fileName = file.name;
            const fileId = Date.now() + '_' + Math.random().toString(36).substr(2, 9);

            if (fileSize <= CHUNK_SIZE) {
                const formData = new FormData();
                formData.append('files[]', file);

                const response = await fetch('{{ route('media-library.upload') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                });
                const data = await response.json();
                if (data.success && data.media) {
                    uploadedMedia.push(...data.media);
                }
                return;
            }

            const totalChunks = Math.ceil(fileSize / CHUNK_SIZE);

            uploadArea.innerHTML = `
            <div style="width: 100%; max-width: 500px; text-align: center;">
                <div style="margin-bottom: 24px;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0073aa" stroke-width="2">
                        <circle cx="12" cy="12" r="10" stroke="#e1e5e9"></circle>
                        <path d="M12 6v6l4 2" stroke="#0073aa"></path>
                    </svg>
                </div>
                <h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #23282d;">Uploading ${fileName}</h3>
                <p style="margin: 0 0 20px 0; color: #666; font-size: 14px;">File ${index + 1} of ${files.length}</p>
                <div class="multi-upload-progress-bar">
                    <div class="multi-upload-progress-fill" id="multi-upload-progress" style="width: 0%"></div>
                </div>
                <p style="margin: 12px 0 0 0; color: #999; font-size: 13px;" id="multi-upload-status">Chunk 0 of ${totalChunks}</p>
            </div>
        `;

            for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                const start = chunkIndex * CHUNK_SIZE;
                const end = Math.min(start + CHUNK_SIZE, fileSize);
                const chunk = file.slice(start, end);

                const formData = new FormData();
                formData.append('chunk', chunk);
                formData.append('chunkIndex', chunkIndex);
                formData.append('totalChunks', totalChunks);
                formData.append('fileId', fileId);
                formData.append('fileName', fileName);
                formData.append('fileSize', fileSize);
                formData.append('mimeType', file.type);

                const progress = Math.round(((chunkIndex + 1) / totalChunks) * 100);
                const progressBar = document.getElementById('multi-upload-progress');
                const statusText = document.getElementById('multi-upload-status');

                if (progressBar) progressBar.style.width = progress + '%';
                if (statusText) statusText.textContent = `Chunk ${chunkIndex + 1} of ${totalChunks} (${progress}%)`;

                try {
                    const response = await fetch('{{ route('media-library.upload-chunk') }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        }
                    });

                    const data = await response.json();

                    if (chunkIndex === totalChunks - 1 && data.media) {
                        uploadedMedia.push(data.media);
                    }
                } catch (error) {
                    console.error('Chunk upload error:', error);
                    throw error;
                }
            }
        }

        (async () => {
            try {
                for (let i = 0; i < files.length; i++) {
                    await uploadFile(files[i], i);
                }

                uploadArea.innerHTML = originalContent;
                initializeMultipleUpload();
                switchMultipleTab('library');
                loadMultipleMedia(true);

                // Auto-select uploaded files
                if (uploadedMedia.length > 0) {
                    setTimeout(() => {
                        uploadedMedia.forEach(media => {
                            if (!multipleSelectedImages.some(img => img.id === media.id)) {
                                const existingIds = getExistingImageIds(multipleInputId);
                                const currentCount = existingIds.length + multipleSelectedImages
                                    .length;
                                if (currentCount < multipleMaxImages) {
                                    multipleSelectedImages.push(media);
                                }
                            }
                        });
                        renderMultipleMedia(multipleMediaList, true);
                        updateMultipleSelectionUI();
                        updateMultipleAttachmentDetails();
                    }, 500);
                }
            } catch (error) {
                uploadArea.innerHTML = originalContent;
                initializeMultipleUpload();
                console.error('Upload error:', error);
                alert('Upload failed: ' + error.message);
            }
        })();
    }

    function initializeMultipleInfiniteScroll() {
        const scrollContainer = document.getElementById('multiple-media-grid');

        scrollContainer.addEventListener('scroll', function() {
            if (multipleIsLoading || !multipleHasMorePages) return;

            const scrollTop = scrollContainer.scrollTop;
            const scrollHeight = scrollContainer.scrollHeight;
            const clientHeight = scrollContainer.clientHeight;

            if (scrollTop + clientHeight >= scrollHeight * 0.8) {
                loadMultipleMedia(false);
            }
        });
    }

    // Search & Filter
    document.addEventListener('DOMContentLoaded', function() {
        let multipleSearchTimeout;

        document.addEventListener('input', function(e) {
            if (e.target.id === 'multiple-search') {
                clearTimeout(multipleSearchTimeout);
                multipleSearchTimeout = setTimeout(() => {
                    loadMultipleMedia(true);
                }, 500);
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target.id === 'multiple-type-filter' || e.target.id ===
                'multi-media-category-filter') {
                loadMultipleMedia(true);
            }
        });
    });

    // Window resize handler
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            hideMultiMobileDetails();
        }
    });
</script>
