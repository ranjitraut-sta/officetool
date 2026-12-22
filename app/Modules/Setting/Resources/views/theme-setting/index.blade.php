@extends('admin.main.app')

@section('content')
    <style>
        :root {
            @foreach ($settings as $setting)
                --{{ str_replace('_', '-', $setting->key_name) }}: {{ $setting->value }};
            @endforeach

            /* UI Palette for the settings page itself */
            --ui-bg: #fcfcfd;
            --ui-card-bg: #ffffff;
            --ui-border: #eef0f2;
            --ui-text-main: #1a1c21;
            --ui-text-muted: #64748b;
            --ui-accent: #6366f1;
            --ui-accent-hover: #4f46e5;
            --ui-success: #10b981;
            --ui-danger: #ef4444;
        }

        .theme-settings-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            background-color: var(--ui-bg);
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* --- Modern Hero Section --- */
        .theme-hero {
            background: var(--ui-card-bg);
            border: 1px solid var(--ui-border);
            border-radius: 1.25rem;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .theme-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: var(--ui-accent);
        }

        .theme-hero h1 {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--ui-text-main);
            margin: 0 0 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .theme-hero p {
            font-size: 1rem;
            color: var(--ui-text-muted);
            margin: 0;
        }

        /* --- Layout --- */
        .theme-content-grid {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 2rem;
            align-items: start;
        }

        /* --- Controls Sidebar --- */
        .theme-controls-card {
            background: var(--ui-card-bg);
            border: 1px solid var(--ui-border);
            border-radius: 1.25rem;
            padding: 1.5rem;
            position: sticky;
            top: 2rem;
            max-height: calc(100vh - 4rem);
            overflow-y: auto;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .controls-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--ui-border);
        }

        .controls-header h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--ui-text-main);
            margin: 0;
        }

        .color-grid {
            display: grid;
            gap: 1rem;
        }

        .color-control {
            background: transparent;
            border: 1px solid var(--ui-border);
            border-radius: 0.75rem;
            padding: 1rem;
            transition: all 0.2s ease;
        }

        .color-control:hover {
            border-color: var(--ui-accent);
            background: #fbfbfe;
        }

        .color-control label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            cursor: pointer;
        }

        .color-label-text {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 500;
            color: var(--ui-text-main);
            font-size: 0.9rem;
        }

        .color-label-icon {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .color-category {
            font-size: 0.65rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .category-primary {
            background: #eef2ff;
            color: #4f46e5;
        }

        .category-background {
            background: #fffbeb;
            color: #b45309;
        }

        .category-text {
            background: #f5f3ff;
            color: #6d28d9;
        }

        .category-accent {
            background: #ecfdf5;
            color: #047857;
        }

        .color-input-wrapper {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .color-picker-btn {
            position: relative;
            width: 42px;
            height: 42px;
            border: 1px solid var(--ui-border);
            border-radius: 0.5rem;
            cursor: pointer;
            overflow: hidden;
            transition: border-color 0.2s;
        }

        .color-picker-btn:hover {
            border-color: var(--ui-accent);
        }

        .color-picker-btn input[type="color"] {
            position: absolute;
            inset: -2px;
            width: calc(100% + 4px);
            height: calc(100% + 4px);
            border: none;
            cursor: pointer;
        }

        .color-text-input {
            flex: 1;
            padding: 0.6rem 0.75rem;
            border: 1px solid var(--ui-border);
            border-radius: 0.5rem;
            font-family: 'JetBrains Mono', 'Courier New', monospace;
            font-size: 0.85rem;
            color: var(--ui-text-main);
            text-transform: uppercase;
            transition: all 0.2s;
        }

        .color-text-input:focus {
            outline: none;
            border-color: var(--ui-accent);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .save-btn-container {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--ui-border);
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .save-btn {
            width: 100%;
            padding: 0.875rem;
            border: none;
            border-radius: 0.75rem;
            background: var(--ui-accent);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .save-btn:hover {
            background: var(--ui-accent-hover);
        }

        .reset-btn {
            width: 100%;
            padding: 0.875rem;
            border: 1px solid var(--ui-border);
            border-radius: 0.75rem;
            background: white;
            color: var(--ui-text-muted);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .reset-btn:hover {
            background: #fff5f5;
            color: var(--ui-danger);
            border-color: #fecaca;
        }

        /* --- Modern Preview Window --- */
        .preview-card {
            background: var(--ui-card-bg);
            border: 1px solid var(--ui-border);
            border-radius: 1.25rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .preview-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--ui-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .preview-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--ui-text-main);
            margin: 0;
        }

        .preview-actions {
            display: flex;
            gap: 0.5rem;
        }

        .preview-btn {
            padding: 0.5rem 0.875rem;
            border: 1px solid var(--ui-border);
            border-radius: 0.5rem;
            background: white;
            color: var(--ui-text-muted);
            font-weight: 500;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .preview-btn:hover {
            border-color: var(--ui-accent);
            color: var(--ui-accent);
        }

        /* Browser-like wrapper */
        .iframe-wrapper {
            padding: 2rem;
            background: #f1f5f9;
        }

        .browser-container {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .browser-toolbar {
            background: #e2e8f0;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 6px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .browser-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .dot-red {
            background: #ff5f56;
        }

        .dot-yellow {
            background: #ffbd2e;
        }

        .dot-green {
            background: #27c93f;
        }

        .browser-address-bar {
            background: white;
            flex: 1;
            margin-left: 12px;
            border-radius: 4px;
            font-size: 0.75rem;
            padding: 4px 12px;
            color: #64748b;
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        #site-preview {
            width: 100%;
            height: 700px;
            border: none;
            display: block;
        }

        .iframe-loading {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            z-index: 10;
        }

        .iframe-loading.hidden {
            display: none;
        }

        .spinner {
            width: 30px;
            height: 30px;
            border: 3px solid var(--ui-border);
            border-top-color: var(--ui-accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 1100px) {
            .theme-content-grid {
                grid-template-columns: 1fr;
            }

            .theme-controls-card {
                position: relative;
                top: 0;
            }
        }
    </style>

    <div class="theme-settings-wrapper">
        <!-- Hero Section -->
        <div class="theme-hero">
            <h1>
                <i class="ri-palette-line"></i>
                Theme Customization
            </h1>
            <p>Fine-tune your brand identity. Adjust colors and see the impact instantly on your live site.</p>
        </div>

        <form action="{{ route('theme-settings.store') }}" method="POST">
            @csrf

            <div class="theme-content-grid">
                <!-- Color Controls Sidebar -->
                <div class="theme-controls-card">
                    <div class="controls-header">
                        <h3>Color Palette</h3>
                    </div>

                    <div class="color-grid">
                        @foreach ($settings as $setting)
                            @php
                                $category = 'primary';
                                if (str_contains($setting->key_name, 'background')) {
                                    $category = 'background';
                                } elseif (str_contains($setting->key_name, 'text')) {
                                    $category = 'text';
                                } elseif (
                                    str_contains($setting->key_name, 'accent') ||
                                    str_contains($setting->key_name, 'secondary')
                                ) {
                                    $category = 'accent';
                                }
                            @endphp

                            <div class="color-control">
                                <label for="{{ $setting->key_name }}">
                                    <span class="color-label-text">
                                        <span class="color-label-icon"
                                            style="background-color: {{ $setting->value }}"></span>
                                        <span>{{ $setting->label }}</span>
                                    </span>
                                    <span class="color-category category-{{ $category }}">
                                        {{ $category }}
                                    </span>
                                </label>

                                <div class="color-input-wrapper">
                                    <div class="color-picker-btn">
                                        <input type="color" id="{{ $setting->key_name }}" class="theme-input"
                                            name="settings[{{ $setting->key_name }}]"
                                            data-css-var="--{{ str_replace('_', '-', $setting->key_name) }}"
                                            data-icon-id="icon-{{ $setting->key_name }}"
                                            value="{{ old('settings.' . $setting->key_name, $setting->value) }}">
                                    </div>
                                    <input type="text" class="color-text-input" id="text-{{ $setting->key_name }}"
                                        value="{{ old('settings.' . $setting->key_name, $setting->value) }}" maxlength="7"
                                        placeholder="#000000">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="save-btn-container">
                        <button type="button" class="reset-btn" onclick="resetColors()">
                            <i class="ri-restart-line"></i>
                            Reset Defaults
                        </button>
                        <button type="submit" class="save-btn">
                            <i class="ri-save-line"></i>
                            Save Changes
                        </button>
                    </div>
                </div>

                <!-- Live Preview -->
                <div class="preview-card">
                    <div class="preview-header">
                        <h3>Live Preview</h3>
                        <div class="preview-actions">
                            <button type="button" class="preview-btn" onclick="refreshPreview()">
                                <i class="ri-refresh-line"></i> Refresh
                            </button>
                            <button type="button" class="preview-btn" onclick="openInNewTab()">
                                <i class="ri-external-link-line"></i> Full View
                            </button>
                        </div>
                    </div>

                    <div class="iframe-wrapper">
                        <div class="browser-container">
                            <div class="browser-toolbar">
                                <div class="browser-dot dot-red"></div>
                                <div class="browser-dot dot-yellow"></div>
                                <div class="browser-dot dot-green"></div>
                                <div class="browser-address-bar">{{ url('/') }}</div>
                            </div>
                            <div style="position: relative;">
                                <div class="iframe-loading" id="iframeLoading">
                                    <div class="spinner"></div>
                                </div>
                                <iframe id="site-preview" src="{{ url('/') }}" onload="hideLoading()"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.theme-input').forEach(colorInput => {
                const textInputId = 'text-' + colorInput.id;
                const textInput = document.getElementById(textInputId);

                colorInput.addEventListener('input', function() {
                    const value = this.value;
                    textInput.value = value.toUpperCase();
                    updateThemeColor(this.dataset.cssVar, value);

                    const iconElement = this.closest('.color-control').querySelector(
                        '.color-label-icon');
                    if (iconElement) {
                        iconElement.style.backgroundColor = value;
                    }
                });

                textInput.addEventListener('input', function() {
                    let value = this.value.trim();
                    if (value && !value.startsWith('#')) {
                        value = '#' + value;
                        this.value = value;
                    }

                    if (/^#[0-9A-F]{6}$/i.test(value)) {
                        colorInput.value = value;
                        updateThemeColor(colorInput.dataset.cssVar, value);

                        const iconElement = this.closest('.color-control').querySelector(
                            '.color-label-icon');
                        if (iconElement) {
                            iconElement.style.backgroundColor = value;
                        }
                    }
                });
            });
        });

        function updateThemeColor(cssVar, value) {
            if (!cssVar || !value) return;
            document.documentElement.style.setProperty(cssVar, value);
            try {
                const iframe = document.getElementById('site-preview');
                if (iframe && iframe.contentDocument) {
                    iframe.contentDocument.documentElement.style.setProperty(cssVar, value);
                }
            } catch (e) {
                console.log('Cross-origin iframe restriction');
            }
        }

        function refreshPreview() {
            const iframe = document.getElementById('site-preview');
            const loading = document.getElementById('iframeLoading');
            loading.classList.remove('hidden');
            iframe.src = iframe.src;
        }

        function openInNewTab() {
            window.open('{{ url('/') }}', '_blank');
        }

        function hideLoading() {
            const loading = document.getElementById('iframeLoading');
            setTimeout(() => {
                loading.classList.add('hidden');
            }, 400);
        }

        function resetColors() {
            if (confirm('Reset all colors to default?')) {
                location.reload();
            }
        }

        window.addEventListener('load', function() {
            hideLoading();
        });
    </script>
@endsection
