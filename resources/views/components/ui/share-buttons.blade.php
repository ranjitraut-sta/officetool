{{-- Share Buttons Component --}}
{{-- <x-ui.share-buttons :entityType="$entityType" :entityId="$entityId" :title="$title" /> --}}

<style>
    /* Share Buttons Styling */
    .share-btn {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: white !important;
        text-decoration: none;
        margin-left: 10px;
        transition: transform 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .share-btn:hover {
        transform: translateY(-3px);
    }

    .share-btn.fb {
        background-color: #3b5998;
    }

    .share-btn.tw {
        background-color: #000000;
    }

    .share-btn.li {
        background-color: #0077b5;
    }

    .share-btn.wa {
        background-color: #25d366;
    }
</style>
<button data-share-platform="facebook" data-entity-type="{{ $entityType }}" data-entity-id="{{ $entityId }}"
    data-share-title="{{ $title ?? '' }}" class="share-btn fb">
    <i class="fa-brands fa-facebook-f"></i>
</button>

<button data-share-platform="twitter" data-entity-type="{{ $entityType }}" data-entity-id="{{ $entityId }}"
    data-share-title="{{ $title ?? '' }}" class="share-btn tw">
    <i class="fa-brands fa-twitter"></i>
</button>

<button data-share-platform="linkedin" data-entity-type="{{ $entityType }}" data-entity-id="{{ $entityId }}"
    data-share-title="{{ $title ?? '' }}" class="share-btn li">
    <i class="fa-brands fa-linkedin-in"></i>
</button>

<button data-share-platform="whatsapp" data-entity-type="{{ $entityType }}" data-entity-id="{{ $entityId }}"
    data-share-title="{{ $title ?? '' }}" class="share-btn wa">
    <i class="fa-brands fa-whatsapp"></i>
</button>

@once
    <script src="{{ asset('admin/assets/js/share-tracker.js') }}"></script>
@endonce
