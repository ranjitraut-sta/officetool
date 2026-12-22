@extends('admin.main.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

        :root {
            --si-accent: #4F46E5;
            --si-accent-bg: #EEF2FF;
            --si-accent-hover: #4338CA;
            --si-teal: #0F6E56;
            --si-teal-bg: #E1F5EE;
            --si-rose: #993556;
            --si-rose-bg: #FBEAF0;
            --si-amber: #854F0B;
            --si-amber-bg: #FAEEDA;
            --si-surface: #ffffff;
            --si-bg: #F8F9FB;
            --si-border: rgba(0, 0, 0, 0.08);
            --si-border-hover: rgba(0, 0, 0, 0.16);
            --si-text: #111827;
            --si-text-2: #6B7280;
            --si-text-3: #9CA3AF;
            --si-radius: 8px;
            --si-radius-lg: 12px;
            --si-focus-ring: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        .si-wrap {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--si-bg);
            min-height: 100vh;
        }

        /* ── Top bar ── */
        .si-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            background: var(--si-surface);
            border-bottom: 1px solid var(--si-border);
            position: sticky;
            top: 0;
            z-index: 10;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .si-topbar-left h1 {
            margin: 0 0 2px;
            font-size: 16px;
            font-weight: 600;
            color: var(--si-text);
        }

        .si-topbar-left p {
            margin: 0;
            font-size: 12px;
            color: var(--si-text-2);
        }

        .si-save-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            background: var(--si-accent);
            color: #fff;
            border: none;
            border-radius: var(--si-radius);
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
            white-space: nowrap;
        }

        .si-save-btn:hover {
            background: var(--si-accent-hover);
        }

        /* ── Layout ── */
        .si-body {
            display: grid;
            grid-template-columns: 200px 1fr;
            min-height: calc(100vh - 57px);
        }

        /* ── Sidebar ── */
        .si-nav {
            background: var(--si-surface);
            border-right: 1px solid var(--si-border);
            padding: 1rem 0.75rem;
            position: sticky;
            top: 57px;
            height: calc(100vh - 57px);
            overflow-y: auto;
        }

        .si-nav-group {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--si-text-3);
            padding: 0.75rem 0.75rem 0.3rem;
        }

        .si-nav-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            border-radius: var(--si-radius);
            font-size: 13px;
            font-weight: 500;
            color: var(--si-text-2);
            cursor: pointer;
            transition: background 0.12s, color 0.12s;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            margin-bottom: 1px;
        }

        .si-nav-item i {
            font-size: 16px;
            flex-shrink: 0;
        }

        .si-nav-item:hover {
            background: var(--si-bg);
            color: var(--si-text);
        }

        .si-nav-item.active {
            background: var(--si-accent-bg);
            color: var(--si-accent);
            font-weight: 600;
        }

        .si-nav-item.active.c-teal {
            background: var(--si-teal-bg);
            color: var(--si-teal);
        }

        .si-nav-item.active.c-rose {
            background: var(--si-rose-bg);
            color: var(--si-rose);
        }

        .si-nav-item.active.c-amber {
            background: var(--si-amber-bg);
            color: var(--si-amber);
        }

        /* ── Content ── */
        .si-content {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* ── Panels ── */
        .si-panel {
            display: none;
            flex-direction: column;
            gap: 1rem;
        }

        .si-panel.active {
            display: flex;
            animation: si-fade 0.2s ease;
        }

        @keyframes si-fade {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Cards ── */
        .si-card {
            background: var(--si-surface);
            border: 1px solid var(--si-border);
            border-radius: var(--si-radius-lg);
            overflow: hidden;
        }

        .si-card-head {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--si-border);
        }

        .si-card-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .si-card-icon.c-indigo {
            background: var(--si-accent-bg);
            color: var(--si-accent);
        }

        .si-card-icon.c-teal {
            background: var(--si-teal-bg);
            color: var(--si-teal);
        }

        .si-card-icon.c-rose {
            background: var(--si-rose-bg);
            color: var(--si-rose);
        }

        .si-card-icon.c-amber {
            background: var(--si-amber-bg);
            color: var(--si-amber);
        }

        .si-card-meta {
            flex: 1;
            min-width: 0;
        }

        .si-card-meta h3 {
            margin: 0 0 1px;
            font-size: 13px;
            font-weight: 600;
            color: var(--si-text);
        }

        .si-card-meta p {
            margin: 0;
            font-size: 11px;
            color: var(--si-text-2);
        }

        .si-badge {
            font-size: 10px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 99px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .si-badge.req {
            background: var(--si-accent-bg);
            color: var(--si-accent);
        }

        .si-badge.opt {
            background: var(--si-bg);
            color: var(--si-text-3);
            border: 1px solid var(--si-border);
        }

        .si-card-body {
            padding: 1.25rem;
        }

        /* ── Form grid ── */
        .si-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
        }

        .si-grid .si-full {
            grid-column: 1 / -1;
        }

        .si-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .si-label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            color: var(--si-text-2);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .si-label i {
            font-size: 13px;
            color: var(--si-text-3);
        }

        .si-input,
        .si-textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--si-border-hover);
            border-radius: var(--si-radius);
            font-family: inherit;
            font-size: 13px;
            color: var(--si-text);
            background: var(--si-surface);
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }

        .si-input::placeholder,
        .si-textarea::placeholder {
            color: var(--si-text-3);
        }

        .si-input:focus,
        .si-textarea:focus {
            border-color: var(--si-accent);
            box-shadow: var(--si-focus-ring);
        }

        .si-textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* ── Social ── */
        .si-social-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1rem;
        }

        .si-social-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            font-weight: 600;
            color: var(--si-text-2);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 5px;
        }

        .si-social-dot {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #fff;
            flex-shrink: 0;
        }

        .dot-facebook {
            background: #1877F2;
        }

        .dot-twitter {
            background: #111111;
        }

        .dot-instagram {
            background: #C13584;
        }

        .dot-youtube {
            background: #FF0000;
        }

        .dot-tiktok {
            background: #010101;
        }

        .dot-whatsapp {
            background: #25D366;
        }

        .dot-linkedin {
            background: #0077B5;
        }

        /* ── Branding ── */
        .si-brand-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }

        .si-brand-card {
            border: 1px solid var(--si-border);
            border-radius: var(--si-radius);
            padding: 1rem;
            background: var(--si-bg);
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .si-brand-title {
            font-size: 11px;
            font-weight: 600;
            color: var(--si-text-2);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .si-brand-title i {
            color: var(--si-amber);
            font-size: 14px;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .si-body {
                grid-template-columns: 1fr;
            }

            .si-nav {
                position: static;
                height: auto;
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
                padding: 0.75rem;
                border-right: none;
                border-bottom: 1px solid var(--si-border);
            }

            .si-nav-group {
                display: none;
            }

            .si-nav-item {
                flex: 1;
                min-width: 100px;
                justify-content: center;
                font-size: 12px;
            }

            .si-content {
                padding: 1rem;
            }
        }
    </style>

    <div class="si-wrap">
        <form action="{{ route('setting.update', $data['setting']->id ?? 0) }}" method="POST" enctype="multipart/form-data"
            id="si-form">
            @csrf
            @method('PUT')

            {{-- Top bar --}}
            <div class="si-topbar">
                <div class="si-topbar-left">
                    <h1>Site Settings</h1>
                    <p>Manage general info, social media, and branding assets</p>
                </div>
                <button type="submit" class="amd-btn amd-btn-primary amd-btn-sm">
                    <i class="ri-save-line"></i> Save changes
                </button>
            </div>

            <div class="si-body">

                {{-- Sidebar --}}
                <nav class="si-nav">
                    <div class="si-nav-group">Configuration</div>

                    <button type="button" class="si-nav-item active" data-tab="general">
                        <i class="ri-settings-3-line"></i> General
                    </button>

                    <button type="button" class="si-nav-item c-teal" data-tab="contact">
                        <i class="ri-contacts-line"></i> Contact
                    </button>

                    <div class="si-nav-group">Appearance</div>

                    <button type="button" class="si-nav-item c-rose" data-tab="social">
                        <i class="ri-share-circle-line"></i> Social media
                    </button>

                    <button type="button" class="si-nav-item c-amber" data-tab="branding">
                        <i class="ri-brush-line"></i> Branding
                    </button>
                </nav>

                {{-- Panels --}}
                <div class="si-content">

                    {{-- General --}}
                    <div class="si-panel active" id="tab-general">

                        <div class="si-card">
                            <div class="si-card-head">
                                <div class="si-card-icon c-indigo"><i class="ri-global-line"></i></div>
                                <div class="si-card-meta">
                                    <h3>Site identity</h3>
                                    <p>Basic information about your site</p>
                                </div>
                                <span class="si-badge req">Required</span>
                            </div>
                            <div class="si-card-body">
                                <div class="si-grid">
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-bookmark-line"></i> Site name</label>
                                        <input type="text" name="site_name" class="si-input"
                                            value="{{ old('site_name', $data['setting']->site_name ?? '') }}"
                                            placeholder="e.g. My Awesome Site">
                                    </div>
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-mail-line"></i> Contact email</label>
                                        <input type="email" name="email" class="si-input"
                                            value="{{ old('email', $data['global_setting']->email ?? '') }}"
                                            placeholder="hello@example.com">
                                    </div>
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-time-line"></i> Opening time</label>
                                        <input type="text" name="opening_time" class="si-input"
                                            value="{{ old('opening_time', $data['global_setting']->opening_time ?? '') }}"
                                            placeholder="Monday – Friday: 9:00 AM – 5:00 PM">
                                    </div>
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-time-line"></i> Closing time</label>
                                        <input type="text" name="closing_time" class="si-input"
                                            value="{{ old('closing_time', $data['global_setting']->closing_time ?? '') }}"
                                            placeholder="Weekend — Closed">
                                    </div>
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-group-line"></i> Default participants</label>
                                        <input type="number" name="default_participants" class="si-input"
                                            value="{{ old('default_participants', $data['global_setting']->default_participants ?? '') }}"
                                            placeholder="e.g. 11">
                                    </div>
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-trophy-line"></i> Achievement title</label>
                                        <input type="text" name="achievement_title" class="si-input"
                                            value="{{ old('achievement_title', $data['global_setting']->achievement_title ?? '') }}"
                                            placeholder="Our Achievements">
                                    </div>
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-calendar-line"></i> Years of experience</label>
                                        <input type="text" name="year_of_experience" class="si-input"
                                            value="{{ old('year_of_experience', $data['global_setting']->year_of_experience ?? '') }}"
                                            placeholder="e.g. 11">
                                    </div>
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-chat-quote-line"></i> Tagline</label>
                                        <input type="text" name="tagline" class="si-input"
                                            value="{{ old('tagline', $data['global_setting']->tagline ?? '') }}"
                                            placeholder="Your tagline here">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="si-card">
                            <div class="si-card-head">
                                <div class="si-card-icon c-teal"><i class="ri-map-2-line"></i></div>
                                <div class="si-card-meta">
                                    <h3>Google map embed</h3>
                                    <p>Paste iframe code from Google Maps</p>
                                </div>
                                <span class="si-badge opt">Optional</span>
                            </div>
                            <div class="si-card-body">
                                <div class="si-field">
                                    <label class="si-label"><i class="ri-code-line"></i> Embed code</label>
                                    <textarea name="google_map" class="si-textarea" placeholder="Paste your Google Maps <iframe> embed code here">{{ old('google_map', $data['global_setting']->google_map ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Contact --}}
                    <div class="si-panel" id="tab-contact">
                        <div class="si-card">
                            <div class="si-card-head">
                                <div class="si-card-icon c-teal"><i class="ri-contacts-line"></i></div>
                                <div class="si-card-meta">
                                    <h3>Contact details</h3>
                                    <p>Phone, helpline, and physical address</p>
                                </div>
                            </div>
                            <div class="si-card-body">
                                <div class="si-grid">
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-phone-line"></i> Phone number</label>
                                        <input type="text" name="phone" class="si-input"
                                            value="{{ old('phone', $data['setting']->phone ?? '') }}"
                                            placeholder="+1 234 567 8900">
                                    </div>
                                    <div class="si-field">
                                        <label class="si-label"><i class="ri-customer-service-2-line"></i>
                                            Helpline</label>
                                        <input type="text" name="helpline" class="si-input"
                                            value="{{ old('helpline', $data['setting']->helpline ?? '') }}"
                                            placeholder="e.g. 1800-123-456">
                                    </div>
                                    <div class="si-field si-full">
                                        <label class="si-label"><i class="ri-map-pin-line"></i> Physical address</label>
                                        <input type="text" name="address" class="si-input"
                                            value="{{ old('address', $data['setting']->address ?? '') }}"
                                            placeholder="Full address including city and country">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Social --}}
                    <div class="si-panel" id="tab-social">
                        <div class="si-card">
                            <div class="si-card-head">
                                <div class="si-card-icon c-rose"><i class="ri-share-circle-line"></i></div>
                                <div class="si-card-meta">
                                    <h3>Social media profiles</h3>
                                    <p>Link your social accounts</p>
                                </div>
                            </div>
                            <div class="si-card-body">
                                <div class="si-social-grid">
                                    @php
                                        $socials = [
                                            'facebook' => [
                                                'icon' => 'ri-facebook-fill',
                                                'label' => 'Facebook',
                                                'placeholder' => 'https://facebook.com/yourpage',
                                            ],
                                            'twitter' => [
                                                'icon' => 'ri-twitter-x-fill',
                                                'label' => 'Twitter / X',
                                                'placeholder' => 'https://x.com/yourhandle',
                                            ],
                                            'instagram' => [
                                                'icon' => 'ri-instagram-fill',
                                                'label' => 'Instagram',
                                                'placeholder' => 'https://instagram.com/youraccount',
                                            ],
                                            'youtube' => [
                                                'icon' => 'ri-youtube-fill',
                                                'label' => 'YouTube',
                                                'placeholder' => 'https://youtube.com/yourchannel',
                                            ],
                                            'tiktok' => [
                                                'icon' => 'ri-tiktok-fill',
                                                'label' => 'TikTok',
                                                'placeholder' => 'https://tiktok.com/@youraccount',
                                            ],
                                            'whatsapp' => [
                                                'icon' => 'ri-whatsapp-fill',
                                                'label' => 'WhatsApp',
                                                'placeholder' => 'https://wa.me/1234567890',
                                            ],
                                            'linkedin' => [
                                                'icon' => 'ri-linkedin-fill',
                                                'label' => 'LinkedIn',
                                                'placeholder' => 'https://linkedin.com/yourpage',
                                            ],
                                        ];
                                    @endphp

                                    @foreach ($socials as $key => $s)
                                        <div class="si-field">
                                            <div class="si-social-label">
                                                <span class="si-social-dot dot-{{ $key }}">
                                                    <i class="{{ $s['icon'] }}"></i>
                                                </span>
                                                {{ $s['label'] }}
                                            </div>
                                            <input type="text" name="{{ $key }}" class="si-input"
                                                value="{{ old($key, $data['global_setting']->{$key} ?? '') }}"
                                                placeholder="{{ $s['placeholder'] }}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Branding --}}
                    <div class="si-panel" id="tab-branding">
                        <div class="si-card">
                            <div class="si-card-head">
                                <div class="si-card-icon c-amber"><i class="ri-brush-line"></i></div>
                                <div class="si-card-meta">
                                    <h3>Branding assets</h3>
                                    <p>Logos, favicon, and background images</p>
                                </div>
                                <span class="si-badge opt">Images</span>
                            </div>
                            <div class="si-card-body">
                                <div class="si-brand-grid">
                                    <div class="si-brand-card">
                                        <div class="si-brand-title"><i class="ri-image-line"></i> Site logo</div>
                                        <x-form.file-upload :id="'logo'" :label="'Logo Image'" :name="'logo'"
                                            :value="isset($data['setting'])
                                                ? $data['setting']->getMediaUrl('logo')
                                                : null" />
                                    </div>
                                    <div class="si-brand-card">
                                        <div class="si-brand-title"><i class="ri-image-line"></i> Footer logo</div>
                                        <x-form.file-upload :id="'footer logo'" :label="'Footer logo Image'" :name="'footer_logo'"
                                            :value="isset($data['setting'])
                                                ? $data['setting']->getMediaUrl('footer_logo')
                                                : null" />
                                    </div>
                                    <div class="si-brand-card">
                                        <div class="si-brand-title"><i class="ri-compass-3-line"></i> Favicon</div>
                                        <x-form.file-upload :id="'favicon'" :label="'Favicon Image'" :name="'favicon'"
                                            :value="isset($data['setting'])
                                                ? $data['setting']->getMediaUrl('favicon')
                                                : null" />
                                    </div>
                                    <div class="si-brand-card">
                                        <div class="si-brand-title"><i class="ri-share-line"></i> Default share image
                                        </div>
                                        <x-form.file-upload :id="'default_image'" :label="'Default Share Image'" :name="'default_image'"
                                            :value="isset($data['setting'])
                                                ? $data['setting']->getMediaUrl('default_image')
                                                : null" />
                                    </div>
                                    <div class="si-brand-card">
                                        <div class="si-brand-title"><i class="ri-lock-2-line"></i> Login background</div>
                                        <x-form.file-upload :id="'login_image'" :label="'Login Background Image'" :name="'login_image'"
                                            :value="isset($data['setting'])
                                                ? $data['setting']->getMediaUrl('login_image')
                                                : null" />
                                    </div>
                                    <div class="si-brand-card">
                                        <div class="si-brand-title"><i class="ri-medal-line"></i> Supported by 1</div>
                                        <x-form.file-upload :id="'support_1'" :label="'Supported By Image 1'" :name="'support_1'"
                                            :value="isset($data['setting'])
                                                ? $data['setting']->getMediaUrl('support_1')
                                                : null" />
                                    </div>
                                    <div class="si-brand-card">
                                        <div class="si-brand-title"><i class="ri-medal-line"></i> Supported by 2</div>
                                        <x-form.file-upload :id="'support_2'" :label="'Supported By Image 2'" :name="'support_2'"
                                            :value="isset($data['setting'])
                                                ? $data['setting']->getMediaUrl('support_2')
                                                : null" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const navItems = document.querySelectorAll('.si-nav-item');
            const panels = document.querySelectorAll('.si-panel');

            function switchTab(tabName) {
                navItems.forEach(b => b.classList.remove('active'));
                panels.forEach(p => p.classList.remove('active'));

                const btn = document.querySelector('.si-nav-item[data-tab="' + tabName + '"]');
                const panel = document.getElementById('tab-' + tabName);

                if (btn) btn.classList.add('active');
                if (panel) panel.classList.add('active');
            }

            // Restore tab from URL hash (e.g. #contact)
            const hash = window.location.hash.replace('#', '');
            const validTabs = ['general', 'contact', 'social', 'branding'];
            if (hash && validTabs.includes(hash)) {
                switchTab(hash);
            }

            // On tab click: switch + update hash
            navItems.forEach(btn => {
                btn.addEventListener('click', function() {
                    const tab = this.getAttribute('data-tab');
                    switchTab(tab);
                    history.replaceState(null, '', '#' + tab);
                });
            });

            // Before form submit: store current tab in hidden input so we can redirect back
            const form = document.getElementById('si-form');
            if (form) {
                form.addEventListener('submit', function() {
                    const activeBtn = document.querySelector('.si-nav-item.active');
                    if (activeBtn) {
                        const tab = activeBtn.getAttribute('data-tab');
                        // append hash to form action
                        const action = form.getAttribute('action').split('#')[0];
                        form.setAttribute('action', action + '#' + tab);
                    }
                });
            }

        });
    </script>
@endsection
