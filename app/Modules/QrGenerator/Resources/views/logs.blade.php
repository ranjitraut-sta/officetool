@extends('admin.main.app')

@section('content')
<style>
    .qr-logs {
        --qr-primary: #662e8f;
        --qr-accent: #932d91;
        --qr-soft: #f5eefa;
        --qr-border: #e9e3ee;
        --qr-muted: #6f6878;
        font-family: 'Inter', system-ui, sans-serif;
        color: #1f1a24;
    }
    .qr-logs .muted { color: var(--qr-muted); }

    .qr-logs .back-link { color: var(--qr-primary); font-weight: 500; text-decoration: none; }
    .qr-logs .back-link:hover { color: var(--qr-accent); text-decoration: underline; }

    .qr-logs .qr-card {
        background: #fff; border: 1px solid var(--qr-border); border-radius: 14px;
        overflow: hidden; box-shadow: 0 1px 3px rgba(102, 46, 143, .06);
    }
    .qr-logs .page-icon {
        width: 52px; height: 52px; border-radius: 14px; flex-shrink: 0; font-size: 1.6rem; color: #fff;
        background: linear-gradient(135deg, #662e8f, #932d91);
        display: flex; align-items: center; justify-content: center;
    }
    .qr-logs .stat {
        background: linear-gradient(135deg, #662e8f, #932d91); color: #fff;
        border-radius: 14px; padding: .9rem 1.75rem; text-align: center; min-width: 160px;
    }
    .qr-logs .code-chip {
        background: var(--qr-soft); color: var(--qr-primary); border: 0;
        border-radius: 8px; padding: .2rem .6rem; font-family: monospace; font-size: .85rem;
    }
    .qr-logs .count-pill {
        background: var(--qr-soft); color: var(--qr-primary);
        border-radius: 99px; padding: .2rem .7rem; font-size: .8rem; font-weight: 600;
    }
    .qr-logs .input-group-text { background: var(--qr-soft); color: var(--qr-primary); border-color: var(--qr-border); }
    .qr-logs .form-control { border-color: var(--qr-border); }
    .qr-logs .form-control:focus { border-color: var(--qr-accent); box-shadow: 0 0 0 3px rgba(147, 45, 145, .15); }

    .qr-logs thead th {
        background: #faf8fc; color: var(--qr-muted); font-size: .75rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: .04em; white-space: nowrap;
        padding: .75rem 1rem; border-color: var(--qr-border);
    }
    .qr-logs tbody td { padding: .9rem 1rem; border-color: var(--qr-border); }
    .qr-logs tbody tr:hover { background: #fcfaff; }

    .qr-logs .device-icon {
        width: 40px; height: 40px; border-radius: 10px; flex-shrink: 0; font-size: 1.2rem;
        background: var(--qr-soft); color: var(--qr-primary);
        display: flex; align-items: center; justify-content: center;
    }
    .qr-logs .truncate {
        max-width: 220px; display: inline-block; vertical-align: middle;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .qr-logs details summary { cursor: pointer; color: var(--qr-accent); font-size: .75rem; }
    .qr-logs details div { max-width: 320px; word-break: break-all; }

    .qr-logs .pagination {
        --bs-pagination-color: #662e8f; --bs-pagination-hover-color: #662e8f;
        --bs-pagination-hover-bg: #f5eefa; --bs-pagination-active-bg: #662e8f;
        --bs-pagination-active-border-color: #662e8f;
    }

    /* Small screens: every row turns into a card */
    @media (max-width: 767.98px) {
        .qr-logs .logs-table thead { display: none; }
        .qr-logs .logs-table,
        .qr-logs .logs-table tbody,
        .qr-logs .logs-table tr,
        .qr-logs .logs-table td { display: block; width: 100%; }
        .qr-logs .logs-table tr { border-bottom: 1px solid var(--qr-border); padding: .5rem 0; }
        .qr-logs .logs-table td { border: 0; padding: .35rem 1rem; text-align: left !important; }
        .qr-logs .logs-table td[data-label]::before {
            content: attr(data-label); display: block; font-size: .7rem; font-weight: 600;
            text-transform: uppercase; color: var(--qr-muted); margin-bottom: .15rem;
        }
    }
</style>

<div class="container-fluid py-4 qr-logs">
    <a href="{{ route('qrgenerator.index') }}" class="back-link small d-inline-block mb-3">
        <i class="ri-arrow-left-line me-1"></i>Back to QR Codes
    </a>

    {{-- Summary --}}
    <div class="qr-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-start gap-3" style="min-width: 0">
                <div class="page-icon" aria-hidden="true"><i class="ri-bar-chart-2-line"></i></div>
                <div style="min-width: 0">
                    <div class="muted small">Scan logs</div>
                    <h3 class="fw-bold mb-2 text-break">{{ $qrRecord->name ?: $qrRecord->qr_code }}</h3>
                    <div class="d-flex flex-wrap align-items-center gap-2 small">
                        <span class="code-chip user-select-all" title="QR code">{{ $qrRecord->qr_code }}</span>
                        @if (!empty($qrRecord->target_url))
                            <a href="{{ $qrRecord->target_url }}" target="_blank" rel="noopener" class="muted text-decoration-none text-break">
                                <i class="ri-external-link-line me-1"></i>{{ $qrRecord->target_url }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="stat">
                <div class="small text-uppercase fw-semibold opacity-75">Total scans</div>
                <div class="fs-2 fw-bold lh-sm">{{ number_format($qrRecord->scan_count) }}</div>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ri-checkbox-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Logs --}}
    <div class="qr-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 px-3 py-3 border-bottom">
            <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0 fw-semibold">Scan history</h5>
                <span class="count-pill">{{ $logs->count() }} of {{ $logs->total() }}</span>
            </div>
            @if ($logs->count())
                <div class="d-flex align-items-center gap-2">
                    <form method="POST" id="bulkDeleteForm" action="{{ route('qrgenerator.logs.delete-selected', $qrRecord->qr_code) }}"
                          onsubmit="return confirm('Delete the selected scan history records?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" id="deleteSelectedBtn" class="btn btn-sm btn-outline-danger" disabled>
                            <i class="ri-delete-bin-line me-1"></i>Delete selected
                        </button>
                    </form>
                    <div class="input-group" style="max-width: 280px;">
                        <span class="input-group-text"><i class="ri-search-line"></i></span>
                        <input type="search" id="logSearch" class="form-control" placeholder="Search this page..." aria-label="Search scan logs on this page">
                    </div>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table logs-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 42px">
                            <input type="checkbox" id="selectAllLogs" class="form-check-input" aria-label="Select all scan history records on this page">
                        </th>
                        <th>Device &amp; browser</th>
                        <th>IP address</th>
                        <th>Came from</th>
                        <th class="text-end">Scanned at</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $agent = (string) $log->user_agent;

                            // Order matters: Edge and Opera also contain "Chrome"
                            $browser = 'Unknown browser';
                            foreach (['Edg' => 'Edge', 'OPR' => 'Opera', 'SamsungBrowser' => 'Samsung Internet', 'Firefox|FxiOS' => 'Firefox', 'Chrome|CriOS' => 'Chrome', 'Safari' => 'Safari'] as $pattern => $label) {
                                if (preg_match('~' . $pattern . '~i', $agent)) { $browser = $label; break; }
                            }

                            $os = '';
                            foreach (['Android' => 'Android', 'iPhone|iPad' => 'iOS', 'Windows' => 'Windows', 'Mac OS' => 'macOS', 'Linux' => 'Linux'] as $pattern => $label) {
                                if (preg_match('~' . $pattern . '~i', $agent)) { $os = $label; break; }
                            }

                            $device = strtolower((string) $log->device_type);
                            $deviceIcon = match ($device) {
                                'mobile' => 'ri-smartphone-line',
                                'tablet' => 'ri-tablet-line',
                                'desktop' => 'ri-computer-line',
                                default => 'ri-device-line',
                            };

                            // The referrer comes from the visitor, so only link real web addresses
                            $isWebLink = preg_match('~^https?://~i', (string) $log->referrer);
                            $referrerHost = $isWebLink ? (parse_url($log->referrer, PHP_URL_HOST) ?: $log->referrer) : $log->referrer;

                            $scannedTime = $log->scanned_at ? \Illuminate\Support\Carbon::parse($log->scanned_at) : null;
                        @endphp
                        <tr class="log-row" data-search="{{ $browser }} {{ $os }} {{ $device }} {{ $log->ip_address }} {{ $log->referrer }}">
                            <td data-label="Select">
                                <input type="checkbox" name="ids[]" value="{{ $log->id }}" form="bulkDeleteForm"
                                       class="form-check-input log-checkbox" aria-label="Select scan record {{ $log->id }}">
                            </td>
                            <td>
                                <div class="d-flex align-items-start gap-3">
                                    <div class="device-icon" aria-hidden="true"><i class="{{ $deviceIcon }}"></i></div>
                                    <div style="min-width: 0">
                                        <div class="fw-semibold">{{ $browser }}{{ $os ? ' on ' . $os : '' }}</div>
                                        <div class="small muted">{{ $log->device_type ? ucfirst($log->device_type) : 'Unknown device' }}</div>
                                        @if ($agent !== '')
                                            <details>
                                                <summary>Full user agent</summary>
                                                <div class="small muted">{{ $agent }}</div>
                                            </details>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td data-label="IP address">
                                <span class="font-monospace small">{{ $log->ip_address ?: '-' }}</span>
                            </td>

                            <td data-label="Came from">
                                @if ($isWebLink)
                                    <a href="{{ $log->referrer }}" target="_blank" rel="noopener noreferrer" class="small text-decoration-none truncate" style="color: var(--qr-primary)" title="{{ $log->referrer }}">{{ $referrerHost }}</a>
                                @elseif ($log->referrer)
                                    <span class="small muted truncate" title="{{ $log->referrer }}">{{ $log->referrer }}</span>
                                @else
                                    <span class="count-pill">Direct scan</span>
                                @endif
                            </td>

                            <td class="text-end small" data-label="Scanned at">
                                @if ($scannedTime)
                                    <div class="fw-semibold">{{ $scannedTime->diffForHumans() }}</div>
                                    <div class="muted">{{ $scannedTime->format('d M Y, h:i A') }}</div>
                                @else
                                    -
                                @endif
                            </td>

                            <td class="text-end" data-label="Actions">
                                <form method="POST" action="{{ route('qrgenerator.logs.delete', [$qrRecord->qr_code, $log->id]) }}" class="d-inline deleteForm"
                                      onsubmit="return confirm('Delete this scan history record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete this scan history record">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="ri-qr-scan-2-line" style="font-size: 3rem; color: var(--qr-accent)"></i>
                                <p class="mb-1 fw-semibold">No scans recorded yet</p>
                                <small class="muted">Once someone scans this QR code, visit details will appear here.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="logNoResults" class="text-center py-4 muted d-none">No matching scans on this page.</div>

        @if ($logs->hasPages())
            <div class="p-3 border-top">
                <x-table.pagination :records="$logs" />
            </div>
        @endif
    </div>
</div>

<script>
(function () {
    const search = document.getElementById('logSearch');
    if (!search) return;

    search.addEventListener('input', () => {
        const term = search.value.trim().toLowerCase();
        let visible = 0;
        document.querySelectorAll('.log-row').forEach(row => {
            const match = row.dataset.search.toLowerCase().includes(term);
            row.classList.toggle('d-none', !match);
            if (match) visible++;
        });
        document.getElementById('logNoResults').classList.toggle('d-none', visible > 0);
    });

    // Select/Deselect all logs
    const selectAllCheckbox = document.getElementById('selectAllLogs');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', () => {
            const isChecked = selectAllCheckbox.checked;
            document.querySelectorAll('.logSelect').forEach(checkbox => {
                checkbox.checked = isChecked;
                checkbox.closest('tr').classList.toggle('selected', isChecked);
            });
            updateDeleteButtonState();
        });
    }

    // Individual log selection
    document.querySelectorAll('.logSelect').forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            const row = checkbox.closest('tr');
            row.classList.toggle('selected', checkbox.checked);
            updateDeleteButtonState();
        });
    });

    function updateDeleteButtonState() {
        const anyChecked = Array.from(document.querySelectorAll('.logSelect')).some(checkbox => checkbox.checked);
        document.getElementById('deleteSelectedBtn').disabled = !anyChecked;
    }
})();
</script>
@endsection
