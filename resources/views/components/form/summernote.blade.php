@props([
    'id' => 'summernote',      // unique ID
    'name' => 'content',       // form field name
    'label' => 'Content',      // label text
    'value' => '',             // initial value
    'placeholder' => 'Enter detailed content...', // placeholder
])

<div class="mb-3">
    <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    <textarea id="{{ $id }}" name="{{ $name }}" class="form-control" rows="6"
        placeholder="{{ $placeholder }}">{{ old($name, $value) }}</textarea>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#{{ $id }}').summernote({
                height: 300,
                placeholder: '{{ $placeholder }}',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
@endpush
