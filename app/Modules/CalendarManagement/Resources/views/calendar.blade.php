@extends('admin.main.app')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <style>
        .calendar-shell {
            width: 100%;
            border-radius: 14px;
            overflow: hidden;
        }

        .calendar-body-full {
            width: 100%;
            min-height: 700px;
        }

        .calendar-badge-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }

        /* FullCalendar full-width & modern SaaS polish */
        #calendar {
            width: 100%;
            min-height: 680px;
            --fc-border-color: #e5e7eb;
            --fc-today-bg-color: rgba(13, 110, 253, 0.06);
            --fc-neutral-bg-color: #f8fafc;
            --fc-page-bg-color: #ffffff;
        }

        .fc .fc-view-harness,
        .fc .fc-scrollgrid {
            width: 100% !important;
        }

        .fc .fc-toolbar.fc-header-toolbar {
            margin-bottom: 1rem;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .fc .fc-toolbar-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #111827;
        }

        .fc .fc-button {
            border-radius: 8px !important;
            font-size: 0.84rem;
            font-weight: 500;
            padding: 0.45rem 0.8rem;
            box-shadow: none !important;
        }

        .fc .fc-button-primary {
            background-color: #ffffff;
            border-color: #d1d5db;
            color: #374151;
        }

        .fc .fc-button-primary:hover,
        .fc .fc-button-primary:not(:disabled).fc-button-active {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: #ffffff;
        }

        .fc .fc-col-header-cell-cushion {
            padding: 0.7rem 0.3rem;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #4b5563;
            text-decoration: none;
        }

        .fc .fc-daygrid-day-frame {
            min-height: 112px;
        }

        .fc .fc-daygrid-day-number {
            font-size: 0.86rem;
            font-weight: 600;
            color: #374151;
            padding: 0.45rem 0.6rem;
            text-decoration: none;
        }

        .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
            background: #0d6efd;
            color: #ffffff;
            border-radius: 999px;
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0.3rem;
            padding: 0;
        }

        .fc-event {
            border: none !important;
            border-radius: 6px !important;
            padding: 3px 7px !important;
            font-size: 0.82rem !important;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.12s ease, filter 0.12s ease;
        }

        .fc-event:hover {
            filter: brightness(0.95);
            transform: translateY(-1px);
        }

        .fc .fc-daygrid-day:hover {
            background-color: rgba(13, 110, 253, 0.03);
        }
    </style>

    <div class="card border-0 shadow-sm calendar-shell">
        {{-- Header --}}
        <div
            class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="calendar-badge-icon">
                    <i class="far fa-calendar-alt"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-semibold text-dark">Office Calendar</h5>
                    <small class="text-muted">Click any date to schedule or click an event to inspect details</small>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="btn-group" role="group" aria-label="Calendar actions">
                    <a href="{{ route('calendar.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-list me-1"></i> List View
                    </a>
                    <a href="{{ route('calendar.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Add Event
                    </a>
                </div>
            </div>
        </div>

        {{-- Legend & Status Bar --}}
        <div
            class="bg-light border-bottom px-4 py-2 d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="d-inline-flex align-items-center gap-1.5 text-muted">
                    <span class="legend-dot bg-primary"></span> Meetings
                </span>
                <span class="d-inline-flex align-items-center gap-1.5 text-muted">
                    <span class="legend-dot bg-success"></span> Holidays / Off
                </span>
                <span class="d-inline-flex align-items-center gap-1.5 text-muted">
                    <span class="legend-dot bg-warning"></span> Deadlines
                </span>
            </div>
            <div class="text-muted" id="calendarStatusText">Loading events...</div>
        </div>

        {{-- Full-View Calendar Body --}}
        <div class="card-body p-2 p-md-3 bg-white calendar-body-full">
            <div id="calendar"></div>
        </div>
    </div>

    {{-- Event Quick-Preview Modal (Bootstrap 5) --}}
    <div class="modal fade" id="eventPreviewModal" tabindex="-1" aria-labelledby="eventPreviewTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-semibold" id="eventPreviewTitle">Event Details</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <div class="mb-2 small text-muted">
                        <i class="far fa-clock me-1"></i>
                        <span id="eventPreviewTime"></span>
                    </div>
                    <p class="mb-0 text-secondary small" id="eventPreviewDesc"></p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
                    <a href="#" id="eventPreviewLink" class="btn btn-primary btn-sm">Open Event</a>
                </div>
            </div>
        </div>
    </div>
@endsection



@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const statusText = document.getElementById('calendarStatusText');
            const modalEl = document.getElementById('eventPreviewModal');
            const hasBootstrapModal = typeof bootstrap !== 'undefined' && modalEl;
            const previewModal = hasBootstrapModal ? new bootstrap.Modal(modalEl) : null;

            function computeCalendarHeight() {
                return Math.max(700, window.innerHeight - 230);
            }

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: computeCalendarHeight(),
                expandRows: true,
                handleWindowResize: true,
                nowIndicator: true,
                dayMaxEvents: 4,
                navLinks: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
                },
                buttonText: {
                    today: 'Today',
                    month: 'Month',
                    week: 'Week',
                    day: 'Day',
                    list: 'Agenda'
                },
                events: {
                    url: '{{ route('calendar.events.json') }}',
                    failure: function() {
                        if (statusText) {
                            statusText.innerHTML =
                                '<span class="text-danger">Failed to load events.</span>';
                        }
                    }
                },
                loading: function(isLoading) {
                    if (!statusText) return;
                    statusText.textContent = isLoading ? 'Syncing schedule...' : 'Schedule up to date';
                },
                selectable: true,
                dateClick: function(info) {
                    const date = encodeURIComponent(info.dateStr);
                    window.location.href = '{{ route('calendar.create') }}?start_date=' + date;
                },
                eventClick: function(info) {
                    info.jsEvent.preventDefault();

                    if (!previewModal) {
                        if (info.event.url) window.location.href = info.event.url;
                        return;
                    }

                    const start = info.event.start ? info.event.start.toLocaleString() : '';
                    const end = info.event.end ? info.event.end.toLocaleString() : '';
                    const desc = info.event.extendedProps?.description ||
                        'No additional description provided.';
                    const link = document.getElementById('eventPreviewLink');

                    document.getElementById('eventPreviewTitle').textContent = info.event.title ||
                        'Event';
                    document.getElementById('eventPreviewTime').textContent = end ?
                        `${start} — ${end}` : start;
                    document.getElementById('eventPreviewDesc').textContent = desc;

                    if (info.event.url) {
                        link.href = info.event.url;
                        link.classList.remove('d-none');
                    } else {
                        link.classList.add('d-none');
                    }

                    previewModal.show();
                },
                eventDidMount: function(info) {
                    if (info.event.extendedProps?.description) {
                        info.el.setAttribute('title', info.event.extendedProps.description);
                    }
                },
                locale: 'en'
            });

            calendar.render();

            window.addEventListener('resize', function() {
                calendar.setOption('height', computeCalendarHeight());
                calendar.updateSize();
            });
        });
    </script>
@endpush
