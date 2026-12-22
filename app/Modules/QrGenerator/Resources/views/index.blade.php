@extends('admin.main.app')

@section('content')
<style>
    /* Everything is scoped to .qr-manager so the main admin layout is not affected */
    .qr-manager {
        --qr-primary: #662e8f;
        --qr-accent: #932d91;
        --qr-soft: #f5eefa;
        --qr-border: #e9e3ee;
        --qr-text: #1f1a24;
        --qr-muted: #6f6878;
        --qr-gradient: linear-gradient(135deg, #662e8f 0%, #932d91 100%);
        font-family: 'Inter', system-ui, sans-serif;
        color: var(--qr-text);
    }

    /* Header */
    .qr-manager .page-icon {
        width: 48px; height: 48px; border-radius: 12px;
        background: var(--qr-gradient); color: #fff; font-size: 1.5rem;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }

    /* Cards */
    .qr-manager .qr-card {
        background: #fff; border: 1px solid var(--qr-border);
        border-radius: 14px; overflow: hidden;
        box-shadow: 0 1px 3px rgba(102, 46, 143, .06);
    }
    .qr-manager .qr-card-head {
        padding: 1rem 1.25rem; border-bottom: 1px solid var(--qr-border);
    }
    .qr-manager .count-pill {
        background: var(--qr-soft); color: var(--qr-primary);
        border-radius: 99px; padding: .15rem .65rem; font-size: .8rem; font-weight: 600;
    }

    /* Inputs */
    .qr-manager .form-control,
    .qr-manager .input-group-text { border-color: var(--qr-border); min-height: 44px; }
    .qr-manager .input-group-text { background: var(--qr-soft); color: var(--qr-primary); }
    .qr-manager .form-control:focus {
        border-color: var(--qr-accent);
        box-shadow: 0 0 0 3px rgba(147, 45, 145, .15);
    }

    /* Buttons */
    .qr-manager .btn { border-radius: 8px; font-weight: 500; }
    .qr-manager .btn-brand,
    .qr-modal .btn-brand {
        background: linear-gradient(135deg, #662e8f, #932d91); border: 0; color: #fff; min-height: 44px;
    }
    .qr-manager .btn-brand:hover,
    .qr-modal .btn-brand:hover { color: #fff; filter: brightness(1.1); }
    .qr-manager .btn-soft { background: var(--qr-soft); color: var(--qr-primary); border: 1px solid transparent; }
    .qr-manager .btn-soft:hover { background: var(--qr-primary); color: #fff; }
    .qr-manager .btn-line { background: #fff; color: var(--qr-muted); border: 1px solid var(--qr-border); }
    .qr-manager .btn-line:hover { color: var(--qr-primary); border-color: var(--qr-accent); }
    .qr-manager .btn-line.danger:hover { color: #b42318; border-color: #f3b4ae; background: #fef3f2; }
    .qr-manager .btn:focus-visible { outline: 3px solid rgba(147, 45, 145, .4); outline-offset: 2px; }

    /* Table */
    .qr-manager thead th {
        background: #faf8fc; color: var(--qr-muted); font-size: .75rem;
        font-weight: 600; text-transform: uppercase; letter-spacing: .04em;
        border-bottom: 1px solid var(--qr-border); padding: .75rem 1rem; white-space: nowrap;
    }
    .qr-manager tbody td { padding: 1rem; border-color: var(--qr-border); }
    .qr-manager tbody tr:hover { background: #fcfaff; }

    .qr-manager .qr-thumb-btn {
        border: 1px solid var(--qr-border); border-radius: 10px; background: #fff;
        padding: 5px; line-height: 0; flex-shrink: 0; transition: .15s ease;
    }
    .qr-manager .qr-thumb-btn:hover { border-color: var(--qr-accent); transform: scale(1.06); }
    .qr-manager .qr-thumb-btn img { width: 56px; height: 56px; }

    .qr-manager .url-truncate {
        max-width: 230px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        display: inline-block; vertical-align: middle;
    }
    .qr-manager .scan-link { color: var(--qr-primary); }
    .qr-manager .icon-btn { border: 0; background: transparent; color: var(--qr-muted); padding: 0 .35rem; }
    .qr-manager .icon-btn:hover,
    .qr-manager .icon-btn.copied { color: var(--qr-primary); }

    .qr-manager .status {
        display: inline-flex; align-items: center; gap: .4rem;
        border-radius: 99px; padding: .25rem .7rem; font-size: .8rem; font-weight: 600;
    }
    .qr-manager .status::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .qr-manager .status.on { background: #ecfdf3; color: #067647; }
    .qr-manager .status.off { background: #f2f4f7; color: #667085; }

    /* Pagination */
    .qr-manager .pagination { --bs-pagination-color: #662e8f; --bs-pagination-hover-color: #662e8f;
        --bs-pagination-hover-bg: #f5eefa; --bs-pagination-active-bg: #662e8f;
        --bs-pagination-active-border-color: #662e8f; }

    /* Mobile: each row becomes a card */
    @media (max-width: 767.98px) {
        .qr-manager .qr-table thead { display: none; }
        .qr-manager .qr-table,
        .qr-manager .qr-table tbody,
        .qr-manager .qr-table tr,
        .qr-manager .qr-table td { display: block; width: 100%; }
        .qr-manager .qr-table tr { border-bottom: 1px solid var(--qr-border); padding: .5rem 0; }
        .qr-manager .qr-table td { border: 0; padding: .4rem 1rem; text-align: left !important; }
        .qr-manager .qr-table td[data-label]::before {
            content: attr(data-label); display: block; font-size: .7rem; font-weight: 600;
            text-transform: uppercase; color: var(--qr-muted); margin-bottom: .2rem;
        }
        .qr-manager .actions { flex-wrap: wrap; justify-content: flex-start !important; }
    }
</style>

<div class="container-fluid py-4 qr-manager">
    {{-- Page Header --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="page-icon" aria-hidden="true"><i class="ri-qr-code-line"></i></div>
        <div>
            <h3 class="mb-0 fw-bold">QR Code Manager</h3>
            <p class="mb-0 small" style="color: var(--qr-muted)">Create, track, and manage dynamic QR codes</p>
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ri-checkbox-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Create QR Form --}}
    <div class="qr-card mb-4">
        <div class="qr-card-head">
            <h5 class="mb-0 fw-semibold">Create a new QR code</h5>
            <small style="color: var(--qr-muted)">Paste a link, give it a name, and you are done.</small>
        </div>
        <div class="p-3 p-md-4">
            <form method="POST" action="{{ route('qrgenerator.store') }}" class="row g-3" id="qrCreateForm">
                @csrf
                <div class="col-lg-6">
                    <label for="targetUrl" class="form-label fw-medium">Website link <span class="text-danger">*</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="ri-link"></i></span>
                        <input type="url" id="targetUrl" name="target_url"
                               class="form-control @error('target_url') is-invalid @enderror"
                               placeholder="https://example.com" value="{{ old('target_url') }}" required>
                    </div>
                    <div class="form-text">Where people go after scanning. Include https://</div>
                </div>
                <div class="col-lg-4">
                    <label for="qrName" class="form-label fw-medium">Name <span class="small" style="color: var(--qr-muted)">(optional)</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="ri-price-tag-3-line"></i></span>
                        <input type="text" id="qrName" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g., Restaurant Menu" value="{{ old('name') }}">
                    </div>
                    <div class="form-text">Helps you find it later.</div>
                </div>
                <div class="col-lg-4">
                    <label for="qrCode" class="form-label fw-medium">Custom code <span class="small" style="color: var(--qr-muted)">(optional)</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="ri-code-line"></i></span>
                        <input type="text" id="qrCode" name="qr_code" maxlength="100"
                               class="form-control @error('qr_code') is-invalid @enderror"
                               placeholder="e.g., menu-notice" value="{{ old('qr_code') }}">
                    </div>
                    <div class="form-text">Leave blank for auto-generated. Letters, numbers, dashes and underscores only.</div>
                </div>
                <div class="col-lg-4">
                    <label for="qrExpiresAt" class="form-label fw-medium">Expires at <span class="small" style="color: var(--qr-muted)">(optional)</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="ri-calendar-line"></i></span>
                        <input type="datetime-local" id="qrExpiresAt" name="expires_at"
                               class="form-control @error('expires_at') is-invalid @enderror"
                               value="{{ old('expires_at') }}">
                    </div>
                    <div class="form-text">After this date the QR will stop working. Leave blank for never.</div>
                </div>
                <div class="col-lg-4">
                    <label for="qrMaxScans" class="form-label fw-medium">Max scans <span class="small" style="color: var(--qr-muted)">(optional)</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="ri-bar-chart-2-line"></i></span>
                        <input type="number" id="qrMaxScans" name="max_scans" min="1"
                               class="form-control @error('max_scans') is-invalid @enderror"
                               placeholder="Unlimited" value="{{ old('max_scans') }}">
                    </div>
                    <div class="form-text">Leave blank for unlimited scans.</div>
                </div>
                <div class="col-lg-2">
                    <label class="form-label d-none d-lg-block">&nbsp;</label>
                    <button type="submit" class="btn btn-brand w-100" id="qrSubmitBtn">
                        <i class="ri-add-line me-1"></i>Create QR
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- QR List --}}
    <div class="qr-card">
        <div class="qr-card-head d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0 fw-semibold">Your QR codes</h5>
                <span class="count-pill">{{ $qrRecords->total() }}</span>
            </div>
            @if($qrRecords->count())
                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text"><i class="ri-search-line"></i></span>
                    <input type="search" id="qrSearch" class="form-control" placeholder="Search this page..." aria-label="Search QR codes on this page">
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table qr-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>QR code</th>
                        <th>Destination</th>
                        <th class="text-center">Scans</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($qrRecords as $qrRecord)
                        @php
                            $scanUrl = route('qrgenerator.scan', $qrRecord->qr_code);
                            $qrBase = 'https://api.qrserver.com/v1/create-qr-code/?color=662e8f&qzone=2&data=' . urlencode($scanUrl);
                            $qrThumbUrl = $qrBase . '&size=150x150';
                            $qrLargeUrl = $qrBase . '&size=600x600';
                            $qrTitle = $qrRecord->name ?: 'Untitled QR';
                        @endphp
                        <tr class="qr-row" data-search="{{ $qrTitle }} {{ $qrRecord->qr_code }} {{ $qrRecord->target_url }} {{ $scanUrl }}">
                            {{-- Thumbnail, name and scan link --}}
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <button type="button" class="qr-thumb-btn js-qr-open"
                                            data-title="{{ $qrTitle }}" data-image="{{ $qrLargeUrl }}" data-url="{{ $scanUrl }}"
                                            aria-label="Enlarge QR code for {{ $qrTitle }}">
                                        <img src="{{ $qrThumbUrl }}" alt="" loading="lazy">
                                    </button>
                                    <div style="min-width: 0">
                                        <div class="fw-semibold">{{ $qrTitle }}</div>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ $scanUrl }}" target="_blank" rel="noopener" class="small text-decoration-none url-truncate scan-link" title="{{ $scanUrl }}">{{ $scanUrl }}</a>
                                            <button type="button" class="icon-btn js-qr-copy" data-url="{{ $scanUrl }}" title="Copy link" aria-label="Copy scan link">
                                                <i class="ri-file-copy-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td data-label="Destination">
                                <a href="{{ $qrRecord->target_url }}" target="_blank" rel="noopener" class="small text-decoration-none url-truncate" style="color: var(--qr-muted)" title="{{ $qrRecord->target_url }}">
                                    {{ $qrRecord->target_url }}
                                </a>
                            </td>

                            <td class="text-center" data-label="Scans">
                                <span class="fw-bold fs-5" style="color: var(--qr-primary)">{{ number_format($qrRecord->scan_count) }}</span>@if($qrRecord->max_scans !== null)<span class="small" style="color: var(--qr-muted)"> / {{ number_format($qrRecord->max_scans) }}</span>@endif
                                @if($qrRecord->localExpiresAt())
                                    <div class="small" style="color: var(--qr-muted)">Expires {{ $qrRecord->localExpiresAt()->format('d M Y, h:i A') }}</div>
                                @endif
                            </td>

                            <td class="text-center" data-label="Status">
                                @if($qrRecord->isExpired())
                                    <span class="status off" style="background:#fef3f2;color:#b42318">Expired</span>
                                @elseif($qrRecord->hasReachedScanLimit())
                                    <span class="status off" style="background:#fffaeb;color:#b54708">Limit reached</span>
                                @elseif($qrRecord->is_active)
                                    <span class="status on">Active</span>
                                @else
                                    <span class="status off">Disabled</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2 actions">
                                    <button type="button" class="btn btn-sm btn-soft js-qr-open"
                                            data-title="{{ $qrTitle }}" data-image="{{ $qrLargeUrl }}" data-url="{{ $scanUrl }}">
                                        <i class="ri-download-2-line me-1"></i>
                                    </button>
                                    <a href="{{ route('qrgenerator.logs', $qrRecord->qr_code) }}" class="btn btn-sm btn-line">
                                        <i class="ri-bar-chart-2-line me-1"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-line js-qr-edit"
                                            data-update-url="{{ route('qrgenerator.update', $qrRecord->qr_code) }}"
                                            data-name="{{ $qrTitle === 'Untitled QR' ? '' : $qrTitle }}"
                                            data-code="{{ $qrRecord->qr_code }}"
                                            data-expires-at="{{ $qrRecord->localExpiresAt()?->format('Y-m-d\TH:i') }}"
                                            data-max-scans="{{ $qrRecord->max_scans }}"
                                            data-url="{{ $qrRecord->target_url }}">
                                        <i class="ri-edit-line me-1"></i>
                                    </button>
                                    <form method="POST" action="{{ route('qrgenerator.destroy', $qrRecord->qr_code) }}" class="d-inline"
                                          onsubmit="return confirm('Delete this QR code permanently? This will also remove all scan logs.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-line danger">
                                            <i class="ri-delete-bin-line me-1"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('qrgenerator.toggle', $qrRecord->qr_code) }}" class="d-inline"
                                          @if($qrRecord->is_active) onsubmit="return confirm('Disable this QR code? Scans will stop working until you enable it again.')" @endif>
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-line {{ $qrRecord->is_active ? 'danger' : '' }}">
                                            <i class="{{ $qrRecord->is_active ? 'ri-pause-circle-line' : 'ri-play-circle-line' }} me-1"></i>{{ $qrRecord->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="ri-qr-scan-2-line" style="font-size: 3rem; color: var(--qr-accent)"></i>
                                <p class="mb-1 fw-semibold">No QR codes yet</p>
                                <button type="button" class="btn btn-sm btn-soft mt-2" onclick="document.getElementById('targetUrl').focus()">
                                    Create your first QR code
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="qrNoResults" class="text-center py-4 d-none" style="color: var(--qr-muted)">
            No matching QR codes on this page.
        </div>

        {{-- Pagination --}}
        @if($qrRecords->hasPages())
            <div class="p-3 border-top">
                <x-table.pagination :records="$qrRecords" />
            </div>
        @endif
    </div>
</div>

{{-- QR Preview & Download Modal --}}
<div class="modal fade qr-modal" id="qrPreviewModal" tabindex="-1" aria-labelledby="qrModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center border-0" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold" id="qrModalTitle">QR Preview</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img id="qrModalImage" src="" alt="Large QR code" class="img-fluid rounded p-2 mb-2" style="border: 1px solid #e9e3ee;">
                <p id="qrModalUrl" class="small text-muted text-break mb-3"></p>
                <button type="button" id="qrDownloadBtn" class="btn btn-brand w-100">
                    <i class="ri-download-2-line me-1"></i>Download PNG
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Edit QR Modal --}}
<div class="modal fade" id="qrEditModal" tabindex="-1" aria-labelledby="qrEditTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="qrEditForm" class="modal-content border-0" style="border-radius: 16px;">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="qrEditTitle">Edit QR code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editQrName" class="form-label fw-medium">Name</label>
                    <input type="text" id="editQrName" name="name" class="form-control" maxlength="255">
                </div>
                <div class="mb-3">
                    <label for="editQrUrl" class="form-label fw-medium">Website link <span class="text-danger">*</span></label>
                    <input type="url" id="editQrUrl" name="target_url" class="form-control" maxlength="2048" required>
                </div>
                <div class="mb-3">
                    <label for="editQrCode" class="form-label fw-medium">Custom code</label>
                    <input type="text" id="editQrCode" name="qr_code" class="form-control" maxlength="100">
                    <div class="form-text">Letters, numbers, dashes and underscores only. Changing this changes the scan link.</div>
                </div>
                <div class="mb-3">
                    <label for="editQrExpiresAt" class="form-label fw-medium">Expires at</label>
                    <input type="datetime-local" id="editQrExpiresAt" name="expires_at" class="form-control">
                    <div class="form-text">Leave blank for never expires.</div>
                </div>
                <div class="mb-3">
                    <label for="editQrMaxScans" class="form-label fw-medium">Max scans</label>
                    <input type="number" id="editQrMaxScans" name="max_scans" min="1" class="form-control" placeholder="Unlimited">
                    <div class="form-text">Leave blank for unlimited scans.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-line" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-brand">Save changes</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const modalEl = document.getElementById('qrPreviewModal');
    const downloadBtn = document.getElementById('qrDownloadBtn');
    let current = { image: '', title: 'qrcode' };

    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }
        // Fallback for plain http (e.g. local or intranet servers)
        return new Promise((resolve, reject) => {
            const area = document.createElement('textarea');
            area.value = text;
            document.body.appendChild(area);
            area.select();
            const ok = document.execCommand('copy');
            area.remove();
            ok ? resolve() : reject();
        });
    }

    document.querySelectorAll('.js-qr-copy').forEach(btn => {
        btn.addEventListener('click', () => {
            copyText(btn.dataset.url).then(() => {
                const icon = btn.querySelector('i');
                btn.classList.add('copied');
                btn.title = 'Copied!';
                icon.className = 'ri-check-line';
                setTimeout(() => {
                    btn.classList.remove('copied');
                    btn.title = 'Copy link';
                    icon.className = 'ri-file-copy-line';
                }, 1500);
            }).catch(() => prompt('Copy this link:', btn.dataset.url));
        });
    });

    document.querySelectorAll('.js-qr-open').forEach(btn => {
        btn.addEventListener('click', () => {
            current = { image: btn.dataset.image, title: btn.dataset.title };
            document.getElementById('qrModalTitle').textContent = btn.dataset.title;
            document.getElementById('qrModalImage').src = btn.dataset.image;
            document.getElementById('qrModalUrl').textContent = btn.dataset.url;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });

    // Save the file directly; open in a new tab if the browser blocks it
    downloadBtn.addEventListener('click', async () => {
        downloadBtn.disabled = true;
        try {
            const response = await fetch(current.image);
            if (!response.ok) throw new Error('Request failed');
            const link = document.createElement('a');
            link.href = URL.createObjectURL(await response.blob());
            link.download = current.title.replace(/[\\/:*?"<>|]+/g, '-') + '.png';
            document.body.appendChild(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        } catch (e) {
            window.open(current.image, '_blank');
        } finally {
            downloadBtn.disabled = false;
        }
    });

    const search = document.getElementById('qrSearch');
    if (search) {
        search.addEventListener('input', () => {
            const term = search.value.trim().toLowerCase();
            let visible = 0;
            document.querySelectorAll('.qr-row').forEach(row => {
                const match = row.dataset.search.toLowerCase().includes(term);
                row.classList.toggle('d-none', !match);
                if (match) visible++;
            });
            document.getElementById('qrNoResults').classList.toggle('d-none', visible > 0);
        });
    }

    // Prevent double submission
    document.getElementById('qrCreateForm').addEventListener('submit', () => {
        const btn = document.getElementById('qrSubmitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Creating...';
    });

    // Edit QR code
    document.querySelectorAll('.js-qr-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('qrEditForm').action = btn.dataset.updateUrl;
            document.getElementById('editQrName').value = btn.dataset.name || '';
            document.getElementById('editQrUrl').value = btn.dataset.url || '';
            document.getElementById('editQrCode').value = btn.dataset.code || '';
            document.getElementById('editQrExpiresAt').value = btn.dataset.expiresAt || '';
            document.getElementById('editQrMaxScans').value = btn.dataset.maxScans || '';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('qrEditModal')).show();
        });
    });
})();
</script>
@endsection
