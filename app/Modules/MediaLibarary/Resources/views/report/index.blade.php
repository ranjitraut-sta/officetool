@extends('admin.main.app')
@section('content')
    <div class="amd-media-library-wrapper py-4">
        <div class="container-fluid">
            {{-- Header Section --}}
            <header class="amd-media-library-header mb-5">
                <div class="row align-items-center g-3">
                    <div class="col-md-6">
                        <h4 class="amd-media-library-title fw-bold mb-1">{{ $data['header_title'] }}</h4>
                        <p class="amd-media-library-subtitle text-muted">Optimize and monitor your storage environment</p>
                    </div>
                    <div class="col-md-6">
                        <div class="amd-media-library-actions d-flex flex-wrap justify-content-md-end gap-3">
                            <div class="amd-media-library-stat-card d-flex align-items-center px-3 py-2">
                                <div class="amd-media-library-stat-icon me-2">
                                    <i class="fas fa-database text-primary"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Total Usage</small>
                                    <span class="fw-bold">{{ $data['total_size_gb'] }} GB</span>
                                </div>
                            </div>
                            <form action="{{ url()->current() }}" method="GET"
                                class="amd-media-library-filter-form d-flex gap-2">
                                <select name="category_id" class="amd-media-library-select">
                                    <option value="">All Categories</option>
                                    @foreach ($data['categories'] as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->title }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="amd-media-library-btn-primary">
                                    <i class="fas fa-search me-2"></i>Filter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="row g-4">
                {{-- Sidebar Analytics --}}
                <div class="col-xl-4 col-lg-5">
                    <div class="amd-media-library-card mb-4">
                        <div class="amd-media-library-card-header">
                            <h6 class="mb-0 fw-bold">Storage Insights</h6>
                        </div>
                        <div class="amd-media-library-card-body">
                            <div class="amd-media-library-chart-container">
                                <canvas id="mimeChart"></canvas>
                                <div class="amd-media-library-chart-center">
                                    <span class="d-block text-muted">Used</span>
                                    <strong class="fs-5">{{ $data['total_size_gb'] }}GB</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="amd-media-library-card">
                        <div class="amd-media-library-card-header d-flex justify-content-between">
                            <h6 class="mb-0 fw-bold">Detailed Analysis</h6>
                            <span class="badge amd-media-library-badge-soft">{{ count($data['reports']) }} Types</span>
                        </div>
                        <div class="amd-media-library-card-body p-0">
                            <div class="amd-media-library-list-group">
                                @foreach ($data['reports'] as $report)
                                    <div
                                        class="amd-media-library-list-item d-flex align-items-center justify-content-between p-3 border-bottom">
                                        <div class="d-flex align-items-center">
                                            <div class="amd-media-library-mime-indicator bg-primary"></div>
                                            <div class="ms-3">
                                                <div class="amd-media-library-mime-label">{{ $report->mime_type }}</div>
                                                <small class="text-muted">{{ $report->total_files }} Files</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span
                                                class="fw-bold d-block">{{ round($report->total_size_bytes / 1048576, 2) }}
                                                MB</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Main Content - Files List --}}
                <div class="col-xl-8 col-lg-7">
                    <div class="amd-media-library-card">
                        <div class="amd-media-library-card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">Asset Explorer</h6>
                            <small class="text-muted">{{ count($data['all_files']) }} items across categories</small>
                        </div>
                        <div class="amd-media-library-card-body p-0">
                            <div class="accordion amd-media-library-accordion" id="mimeAccordion">
                                @foreach ($data['all_files']->groupBy('mime_type') as $mime => $files)
                                    @php
                                        $safeMime = Str::slug($mime);
                                        $totalMimeSize = round($files->sum('file_size') / 1048576, 2);
                                    @endphp

                                    <div class="accordion-item border-0">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed amd-media-library-accordion-btn"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse-{{ $safeMime }}">
                                                <div class="d-flex justify-content-between w-100 align-items-center me-3">
                                                    <div class="d-flex align-items-center">
                                                        <span class="amd-media-library-folder-icon me-3"><i
                                                                class="fas fa-folder"></i></span>
                                                        <div>
                                                            <code class="amd-media-library-code">{{ $mime }}</code>
                                                            <span class="ms-2 small text-muted">({{ count($files) }}
                                                                assets)</span>
                                                        </div>
                                                    </div>
                                                    <span class="amd-media-library-size-tag">{{ $totalMimeSize }} MB</span>
                                                </div>
                                            </button>
                                        </h2>

                                        <div id="collapse-{{ $safeMime }}" class="accordion-collapse collapse"
                                            data-bs-parent="#mimeAccordion">
                                            <div class="accordion-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table amd-media-library-table mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th class="ps-4">Resource Name</th>
                                                                <th class="text-end pe-4">Size</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($files as $file)
                                                                <tr>
                                                                    <td class="ps-4">
                                                                        <div class="d-flex align-items-center">
                                                                            <div
                                                                                class="amd-media-library-file-preview me-3">
                                                                                @if ($file->file_type == 'image')
                                                                                    <i
                                                                                        class="fas fa-image text-success"></i>
                                                                                @elseif($file->file_type == 'video')
                                                                                    <i
                                                                                        class="fas fa-play-circle text-danger"></i>
                                                                                @elseif(str_contains($file->mime_type, 'pdf'))
                                                                                    <i
                                                                                        class="fas fa-file-pdf text-warning"></i>
                                                                                @else
                                                                                    <i
                                                                                        class="fas fa-file-alt text-secondary"></i>
                                                                                @endif
                                                                            </div>
                                                                            <div>
                                                                                <span
                                                                                    class="amd-media-library-filename">{{ $file->display_name }}</span>
                                                                                <small
                                                                                    class="amd-media-library-date">{{ \Carbon\Carbon::parse($file->created_at)->format('M d, Y') }}</small>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="text-end pe-4">
                                                                        <span
                                                                            class="amd-media-library-filesize">{{ $file->size_mb }}
                                                                            MB</span>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* CSS Variables for Consistent Branding */
        :root {
            --amd-primary: #4f46e5;
            --amd-primary-soft: #eef2ff;
            --amd-surface: #ffffff;
            --amd-bg: #f8fafc;
            --amd-text-main: #1e293b;
            --amd-text-muted: #64748b;
            --amd-border: #e2e8f0;
            --amd-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --amd-radius: 12px;
        }

        /* Base Wrapper */
        .amd-media-library-wrapper {
            background-color: var(--amd-bg);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: var(--amd-text-main);
        }

        /* Card Styling */
        .amd-media-library-card {
            background: var(--amd-surface);
            border: 1px solid var(--amd-border);
            border-radius: var(--amd-radius);
            box-shadow: var(--amd-shadow);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        .amd-media-library-card-header {
            padding: 1.25rem;
            border-bottom: 1px solid var(--amd-border);
            background: var(--amd-surface);
        }

        /* UI Components */
        .amd-media-library-stat-card {
            background: white;
            border-radius: 10px;
            border: 1px solid var(--amd-border);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .amd-media-library-btn-primary {
            background: var(--amd-primary);
            color: white;
            border: none;
            padding: 0.6rem 1.25rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .amd-media-library-btn-primary:hover {
            background: #4338ca;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .amd-media-library-select {
            border: 1px solid var(--amd-border);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            color: var(--amd-text-main);
            background-color: white;
            outline: none;
        }

        /* Chart Center Text */
        .amd-media-library-chart-container {
            position: relative;
            height: 250px;
        }

        .amd-media-library-chart-center {
            position: absolute;
            top: 55%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            pointer-events: none;
        }

        /* List & Indicator */
        .amd-media-library-mime-indicator {
            width: 4px;
            height: 24px;
            border-radius: 10px;
        }

        .amd-media-library-mime-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--amd-text-main);
        }

        /* Accordion Customization */
        .amd-media-library-accordion-btn {
            background: white !important;
            box-shadow: none !important;
            padding: 1.25rem;
            border-bottom: 1px solid var(--amd-border) !important;
        }

        .amd-media-library-accordion-btn:not(.collapsed) {
            color: var(--amd-primary);
            background: var(--amd-primary-soft) !important;
        }

        .amd-media-library-folder-icon {
            width: 35px;
            height: 35px;
            background: var(--amd-primary-soft);
            color: var(--amd-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        /* Table Styling */
        .amd-media-library-table thead th {
            background: #f1f5f9;
            color: var(--amd-text-muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
            padding: 10px 20px;
        }

        .amd-media-library-file-preview {
            width: 40px;
            height: 40px;
            background: #f8fafc;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .amd-media-library-filename {
            display: block;
            font-weight: 500;
            font-size: 0.9rem;
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .amd-media-library-date {
            font-size: 0.75rem;
            color: var(--amd-text-muted);
        }

        .amd-media-library-size-tag {
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .amd-media-library-badge-soft {
            background: var(--amd-primary-soft);
            color: var(--amd-primary);
            font-weight: 500;
        }

        /* Mobile Responsive Adjustments */
        @media (max-width: 768px) {
            .amd-media-library-header {
                text-align: center;
            }

            .amd-media-library-actions {
                justify-content: center;
                margin-top: 1rem;
            }

            .amd-media-library-filter-form {
                width: 100%;
                flex-direction: column;
            }

            .amd-media-library-filename {
                max-width: 150px;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('mimeChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($data['chart_labels']) !!},
                    datasets: [{
                        data: {!! json_encode($data['chart_data']) !!},
                        backgroundColor: ['#4f46e5', '#10b981', '#3b82f6', '#f59e0b', '#ef4444',
                            '#8b5cf6', '#f97316'
                        ],
                        borderWidth: 4,
                        borderColor: '#ffffff',
                        hoverOffset: 15
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '82%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            cornerRadius: 8,
                            titleFont: {
                                size: 14
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
