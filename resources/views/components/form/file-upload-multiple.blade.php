@props(['name', 'label', 'id' => $name, 'values' => [], 'required' => false, 'max' => 10])

@php
    $errorClass = $errors->has($name) ? 'is-invalid' : '';
    $existingImages = is_array($values) ? $values : [];
@endphp

<x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>

<div class="multiple-upload-wrapper" id="{{ $id }}_wrapper" data-name="{{ $name }}">

    <!-- ✅ Delete tracking field -->
    <input type="hidden" id="{{ $id }}_deleted" name="{{ $name }}_deleted" value="">

    <!-- Carousel Container -->
    <div class="image-carousel-container" id="{{ $id }}_carousel_container"
         style="display: {{ count($existingImages) > 0 ? 'block' : 'none' }}; margin-bottom: 16px;">

        <!-- Main Carousel -->
        <div class="carousel-main" style="position: relative; width: 100%; max-width: 400px; aspect-ratio: 16/9; border-radius: 12px; overflow: hidden; background: #f8f9fa; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">

            <!-- Slides Container -->
            <div class="carousel-slides" id="{{ $id }}_slides" style="display: flex; transition: transform 0.3s ease; height: 100%;">
                @foreach ($existingImages as $index => $image)
                    @php
                        $mediaId = is_array($image) ? ($image['id'] ?? '') : $image;
                        $mediaUrl = is_array($image) ? ($image['url'] ?? '') : $image;
                    @endphp
                    <div class="carousel-slide"
                         data-index="{{ $index }}"
                         data-media-id="{{ $mediaId }}"
                         data-is-existing="1"
                         style="min-width: 100%; height: 100%; position: relative;">
                        <img src="{{ $mediaUrl }}" style="width: 100%; height: 100%; object-fit: contain; background: #f0f0f0;">
                        <input type="hidden" name="{{ $name }}[]" value="{{ $mediaId }}">

                        <!-- Delete Button on Slide -->
                        <button type="button" class="carousel-delete-btn"
                                onclick="removeCarouselImage('{{ $id }}', {{ $index }})"
                                style="position: absolute; top: 10px; right: 10px; background: rgba(220, 53, 69, 0.9); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: all 0.2s;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                @endforeach
            </div>

            <!-- Navigation Arrows -->
            <button type="button" class="carousel-nav carousel-prev" onclick="carouselPrev('{{ $id }}')"
                    style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.9); border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); transition: all 0.2s; {{ count($existingImages) <= 1 ? 'display: none;' : '' }}"
                    onmouseover="this.style.background='#fff'; this.style.transform='translateY(-50%) scale(1.1)'"
                    onmouseout="this.style.background='rgba(255,255,255,0.9)'; this.style.transform='translateY(-50%)'">
                <i class="fas fa-chevron-left" style="color: #333; font-size: 16px;"></i>
            </button>

            <button type="button" class="carousel-nav carousel-next" onclick="carouselNext('{{ $id }}')"
                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.9); border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); transition: all 0.2s; {{ count($existingImages) <= 1 ? 'display: none;' : '' }}"
                    onmouseover="this.style.background='#fff'; this.style.transform='translateY(-50%) scale(1.1)'"
                    onmouseout="this.style.background='rgba(255,255,255,0.9)'; this.style.transform='translateY(-50%)'">
                <i class="fas fa-chevron-right" style="color: #333; font-size: 16px;"></i>
            </button>

            <!-- Slide Counter -->
            <div class="carousel-counter" id="{{ $id }}_slide_counter"
                 style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.6); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                1 / {{ count($existingImages) }}
            </div>
        </div>

        <!-- Thumbnail Strip -->
        <div class="carousel-thumbnails" id="{{ $id }}_thumbnails"
             style="display: flex; gap: 8px; margin-top: 12px; overflow-x: auto; padding: 4px 0; max-width: 400px;">
            @foreach ($existingImages as $index => $image)
                @php
                    $mediaUrl = is_array($image) ? ($image['url'] ?? '') : $image;
                @endphp
                <div class="carousel-thumb {{ $index === 0 ? 'active' : '' }}"
                     data-index="{{ $index }}"
                     onclick="goToSlide('{{ $id }}', {{ $index }})"
                     style="min-width: 60px; width: 60px; height: 60px; border-radius: 8px; overflow: hidden; cursor: pointer; border: 3px solid {{ $index === 0 ? '#0073aa' : 'transparent' }}; transition: all 0.2s; flex-shrink: 0;">
                    <img src="{{ $mediaUrl }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            @endforeach
        </div>
    </div>

    <!-- Hidden Grid for Form Data (when no carousel view needed) -->
    <div class="selected-images-grid" id="{{ $id }}_grid" style="display: none;">
        @foreach ($existingImages as $index => $image)
            @php
                $mediaId = is_array($image) ? ($image['id'] ?? '') : $image;
            @endphp
            <div class="selected-image-item" data-index="{{ $index }}">
                <input type="hidden" name="{{ $name }}[]" value="{{ $mediaId }}">
            </div>
        @endforeach
    </div>

    <!-- Add More Button -->
    <div class="add-image-btn" onclick="openMultipleImageModal('{{ $id }}', '{{ $name }}', {{ $max }})"
        style="width: 120px; height: 50px; border: 2px dashed #ccc; border-radius: 8px; display: flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; transition: all 0.2s;"
        onmouseover="this.style.borderColor='#0073aa'; this.style.background='#f0f8ff'"
        onmouseout="this.style.borderColor='#ccc'; this.style.background='transparent'">
        <i class="fas fa-plus" style="font-size: 16px; color: #666;"></i>
        <span style="font-size: 12px; color: #666;">Add</span>
        <span style="font-size: 11px; color: #999;" id="{{ $id }}_counter">{{ count($existingImages) }}/{{ $max }}</span>
    </div>

    <!-- Hidden container for form data -->
    <div id="{{ $id }}_hidden_inputs"></div>
</div>

@error($name)
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror

<style>
    .carousel-thumb:hover {
        border-color: #0073aa !important;
        opacity: 0.8;
    }

    .carousel-thumb.active {
        border-color: #0073aa !important;
    }

    .carousel-delete-btn:hover {
        background: rgba(220, 53, 69, 1) !important;
        transform: scale(1.1);
    }

    .carousel-thumbnails::-webkit-scrollbar {
        height: 6px;
    }

    .carousel-thumbnails::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .carousel-thumbnails::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }

    .carousel-thumbnails::-webkit-scrollbar-thumb:hover {
        background: #999;
    }

    @media (max-width: 480px) {
        .carousel-main {
            max-width: 100% !important;
        }

        .carousel-thumbnails {
            max-width: 100% !important;
        }

        .carousel-nav {
            width: 32px !important;
            height: 32px !important;
        }
    }
</style>

<script>
// Carousel state management
window.carouselStates = window.carouselStates || {};

function initCarousel(id) {
    if (!window.carouselStates[id]) {
        window.carouselStates[id] = {
            currentIndex: 0,
            totalSlides: document.querySelectorAll(`#${id}_slides .carousel-slide`).length
        };
    }
}

function updateCarouselView(id) {
    const state = window.carouselStates[id];
    if (!state) return;

    const slides = document.getElementById(`${id}_slides`);
    const counter = document.getElementById(`${id}_slide_counter`);
    const thumbnails = document.querySelectorAll(`#${id}_thumbnails .carousel-thumb`);

    if (slides) {
        slides.style.transform = `translateX(-${state.currentIndex * 100}%)`;
    }

    if (counter) {
        counter.textContent = `${state.currentIndex + 1} / ${state.totalSlides}`;
    }

    thumbnails.forEach((thumb, index) => {
        thumb.style.borderColor = index === state.currentIndex ? '#0073aa' : 'transparent';
        thumb.classList.toggle('active', index === state.currentIndex);
    });
}

function carouselPrev(id) {
    initCarousel(id);
    const state = window.carouselStates[id];

    state.currentIndex = state.currentIndex > 0 ? state.currentIndex - 1 : state.totalSlides - 1;
    updateCarouselView(id);
}

function carouselNext(id) {
    initCarousel(id);
    const state = window.carouselStates[id];

    state.currentIndex = state.currentIndex < state.totalSlides - 1 ? state.currentIndex + 1 : 0;
    updateCarouselView(id);
}

function goToSlide(id, index) {
    initCarousel(id);
    window.carouselStates[id].currentIndex = index;
    updateCarouselView(id);
}

// ✅ Track deleted image IDs
function trackDeletedImage(id, mediaId, isExisting) {
    // Only track existing images (from database)
    if (!isExisting || !mediaId) return;

    const deletedInput = document.getElementById(`${id}_deleted`);
    if (!deletedInput) return;

    let deletedIds = deletedInput.value ? deletedInput.value.split(',').filter(Boolean) : [];
    const mediaIdStr = String(mediaId);

    if (!deletedIds.includes(mediaIdStr)) {
        deletedIds.push(mediaIdStr);
        deletedInput.value = deletedIds.join(',');
    }

    console.log('Deleted IDs:', deletedInput.value);
}

function removeCarouselImage(id, index) {
    if (!confirm('Are you sure you want to remove this image?')) return;

    const slidesContainer = document.getElementById(`${id}_slides`);
    const thumbnailsContainer = document.getElementById(`${id}_thumbnails`);
    const carouselContainer = document.getElementById(`${id}_carousel_container`);

    // Get slide to remove
    const slides = slidesContainer.querySelectorAll('.carousel-slide');
    const slideToRemove = slides[index];

    if (slideToRemove) {
        // ✅ Track deleted image if it's existing
        const mediaId = slideToRemove.dataset.mediaId;
        const isExisting = slideToRemove.dataset.isExisting === '1';
        trackDeletedImage(id, mediaId, isExisting);

        // Remove slide
        slideToRemove.remove();
    }

    // Remove thumbnail
    const thumbnails = thumbnailsContainer.querySelectorAll('.carousel-thumb');
    if (thumbnails[index]) {
        thumbnails[index].remove();
    }

    // Update indices
    const remainingSlides = slidesContainer.querySelectorAll('.carousel-slide');
    const remainingThumbs = thumbnailsContainer.querySelectorAll('.carousel-thumb');

    remainingSlides.forEach((slide, i) => {
        slide.dataset.index = i;
        const deleteBtn = slide.querySelector('.carousel-delete-btn');
        if (deleteBtn) {
            deleteBtn.setAttribute('onclick', `removeCarouselImage('${id}', ${i})`);
        }
    });

    remainingThumbs.forEach((thumb, i) => {
        thumb.dataset.index = i;
        thumb.setAttribute('onclick', `goToSlide('${id}', ${i})`);
    });

    // Update state
    const newTotal = remainingSlides.length;
    window.carouselStates[id] = {
        currentIndex: Math.min(index, Math.max(0, newTotal - 1)),
        totalSlides: newTotal
    };

    if (newTotal === 0) {
        carouselContainer.style.display = 'none';
    } else {
        // Update navigation arrows visibility
        const prevBtn = carouselContainer.querySelector('.carousel-prev');
        const nextBtn = carouselContainer.querySelector('.carousel-next');
        if (prevBtn) prevBtn.style.display = newTotal <= 1 ? 'none' : 'flex';
        if (nextBtn) nextBtn.style.display = newTotal <= 1 ? 'none' : 'flex';

        updateCarouselView(id);
    }

    // Update counter
    updateMultipleCounter(id);
}

function addToCarousel(id, media) {
    const carouselContainer = document.getElementById(`${id}_carousel_container`);
    const slidesContainer = document.getElementById(`${id}_slides`);
    const thumbnailsContainer = document.getElementById(`${id}_thumbnails`);

    const currentSlides = slidesContainer.querySelectorAll('.carousel-slide');
    const newIndex = currentSlides.length;

    // Add new slide (data-is-existing="0" for newly added)
    const slideHtml = `
        <div class="carousel-slide"
             data-index="${newIndex}"
             data-media-id="${media.id}"
             data-is-existing="0"
             style="min-width: 100%; height: 100%; position: relative;">
            <img src="${media.url}" style="width: 100%; height: 100%; object-fit: contain; background: #f0f0f0;">
            <input type="hidden" name="${document.getElementById(`${id}_wrapper`).dataset.name}[]" value="${media.id}">
            <button type="button" class="carousel-delete-btn"
                    onclick="removeCarouselImage('${id}', ${newIndex})"
                    style="position: absolute; top: 10px; right: 10px; background: rgba(220, 53, 69, 0.9); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: all 0.2s;">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    slidesContainer.insertAdjacentHTML('beforeend', slideHtml);

    // Add new thumbnail
    const thumbHtml = `
        <div class="carousel-thumb" data-index="${newIndex}"
             onclick="goToSlide('${id}', ${newIndex})"
             style="min-width: 60px; width: 60px; height: 60px; border-radius: 8px; overflow: hidden; cursor: pointer; border: 3px solid transparent; transition: all 0.2s; flex-shrink: 0;">
            <img src="${media.url}" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    `;
    thumbnailsContainer.insertAdjacentHTML('beforeend', thumbHtml);

    // Show carousel if hidden
    carouselContainer.style.display = 'block';

    // Update navigation arrows
    const totalSlides = newIndex + 1;
    const prevBtn = carouselContainer.querySelector('.carousel-prev');
    const nextBtn = carouselContainer.querySelector('.carousel-next');
    if (prevBtn) prevBtn.style.display = totalSlides > 1 ? 'flex' : 'none';
    if (nextBtn) nextBtn.style.display = totalSlides > 1 ? 'flex' : 'none';

    // Update state and go to new slide
    window.carouselStates[id] = {
        currentIndex: newIndex,
        totalSlides: totalSlides
    };
    updateCarouselView(id);
}

// Override confirmMultipleSelection to use carousel
window.confirmMultipleSelection = function() {
    if (!multipleInputId || !multipleInputName || multipleSelectedImages.length === 0) return;

    multipleSelectedImages.forEach((media) => {
        addToCarousel(multipleInputId, media);
    });

    updateMultipleCounter(multipleInputId);
    closeMultipleImageModal();
};

// Initialize carousels on page load
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.image-carousel-container').forEach(container => {
        const id = container.id.replace('_carousel_container', '');
        initCarousel(id);
    });
});
</script>

@once
    @include('medialibarary::media-library.multiple-image-modal')
@endonce
