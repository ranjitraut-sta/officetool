<?php

namespace App\Modules\CalendarManagement\Controllers;

use App\Core\Http\BaseController;
use App\Modules\CalendarManagement\Requests\StoreEventRequest;
use App\Modules\CalendarManagement\Requests\UpdateEventRequest;
use App\Modules\CalendarManagement\Services\Interfaces\CalendarEventServiceInterface;
use Illuminate\Http\Request;

class CalendarEventController extends BaseController
{
    protected CalendarEventServiceInterface $service;

    public function __construct(CalendarEventServiceInterface $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('length', 10);
        $filters = $request->only(['event_type', 'search']);

        $data = $this->prepareCommonData('Office Calendar');
        $data['records'] = $this->service->getAllEvents($filters, $perPage);
        $data['eventTypes'] = $this->service->getEventTypes();
        $data['filters'] = $filters;

        return view('calendarmanagement::index', ['data' => $data]);
    }

    public function calendar(Request $request)
    {
        $data = $this->prepareCommonData('Calendar View');
        $data['eventTypes'] = $this->service->getEventTypes();
        $data['filters'] = $request->only(['event_type']);

        return view('calendarmanagement::calendar', ['data' => $data]);
    }

    public function eventsJson(Request $request)
    {
        $start = $request->input('start', date('Y-m-d'));
        $end = $request->input('end', date('Y-m-d', strtotime('+1 month')));
        $eventType = $request->input('event_type');

        $query = $this->service->getEventsForRange($start, $end);

        if ($eventType) {
            $query = $query->where('event_type', $eventType);
        }

        $events = [];
        foreach ($query as $event) {
            $events[] = [
                'id' => $event->id,
                'title' => $event->title,
                'start' => $event->start_date . ($event->start_time ? 'T' . $event->start_time : ''),
                'end' => ($event->end_date ? $event->end_date . ($event->end_time ? 'T' . $event->end_time : '') : null),
                'allDay' => $event->is_all_day,
                'backgroundColor' => $event->color ?: $event->event_color,
                'borderColor' => $event->color ?: $event->event_color,
                'extendedProps' => [
                    'type' => $event->event_type_label,
                    'type_color' => $event->event_type_color,
                    'description' => $event->description,
                    'creator' => $event->creator->name ?? 'N/A',
                ],
                'url' => route('calendar.show', $event->id),
            ];
        }

        return response()->json($events);
    }

    public function create()
    {
        $data = $this->prepareCommonData('Create Event');
        $data['eventTypes'] = $this->service->getEventTypes();

        return view('calendarmanagement::create', ['data' => $data]);
    }

    public function store(StoreEventRequest $request)
    {
        try {
            $this->service->createEvent($request->validated(), $this->getCurrentLoginUserId());

            return $this->redirectWithSuccess('calendar.calendar', 'Event created successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function show($id)
    {
        $data = $this->prepareCommonData('Event Details');
        $data['event'] = $this->service->findEvent($id);

        return view('calendarmanagement::show', ['data' => $data]);
    }

    public function edit($id)
    {
        $data = $this->prepareCommonData('Edit Event');
        $data['event'] = $this->service->findEvent($id);
        $data['eventTypes'] = $this->service->getEventTypes();

        return view('calendarmanagement::edit', ['data' => $data]);
    }

    public function update(UpdateEventRequest $request, $id)
    {
        try {
            $this->service->updateEvent($id, $request->validated(), $this->getCurrentLoginUserId());

            return $this->redirectWithSuccess('calendar.index', 'Event updated successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->service->deleteEvent($id);

            return $this->redirectWithSuccess('calendar.index', 'Event deleted successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }
}
