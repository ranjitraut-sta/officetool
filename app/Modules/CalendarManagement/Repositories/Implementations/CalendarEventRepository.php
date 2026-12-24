<?php

namespace App\Modules\CalendarManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\CalendarManagement\Models\CalendarEvent;
use App\Modules\CalendarManagement\Repositories\Interfaces\CalendarEventRepositoryInterface;

class CalendarEventRepository extends BaseRepository implements CalendarEventRepositoryInterface
{
    public function __construct(CalendarEvent $model)
    {
        parent::__construct($model);
    }

    public function paginateEvents(int $perPage, array $filters = [])
    {
        $query = $this->model->with('creator');

        if (!empty($filters['event_type'])) {
            $query->where('event_type', $filters['event_type']);
        }
        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('start_date')->paginate($perPage);
    }

    public function getEventsForRange(string $startDate, string $endDate)
    {
        return $this->model->with('creator')
            ->whereBetween('start_date', [$startDate, $endDate])
            ->orderBy('start_date')
            ->get();
    }

    public function findForUser(int $userId, int $eventId)
    {
        return $this->model->with('creator')->findOrFail($eventId);
    }

    public function getEventTypes(): array
    {
        return [
            'meeting' => 'Meeting',
            'holiday' => 'Holiday',
            'notice' => 'Notice',
            'deadline' => 'Deadline',
            'birthday' => 'Birthday',
        ];
    }
}
