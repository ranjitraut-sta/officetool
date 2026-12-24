<?php

namespace App\Modules\CalendarManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\CalendarManagement\Repositories\Interfaces\CalendarEventRepositoryInterface;
use App\Modules\CalendarManagement\Services\Interfaces\CalendarEventServiceInterface;
use App\Modules\Notification\Services\Interfaces\NotificationServiceInterface;
use Illuminate\Support\Facades\DB;

class CalendarEventService extends BaseService implements CalendarEventServiceInterface
{
    protected NotificationServiceInterface $notificationService;

    public function __construct(CalendarEventRepositoryInterface $repository, NotificationServiceInterface $notificationService)
    {
        parent::__construct($repository);
        $this->notificationService = $notificationService;
    }

    public function getAllEvents(array $filters, int $perPage)
    {
        return $this->repository->paginateEvents($perPage, $filters);
    }

    public function getEventsForRange(string $startDate, string $endDate)
    {
        return $this->repository->getEventsForRange($startDate, $endDate);
    }

    public function createEvent(array $data, int $createdBy)
    {
        return DB::transaction(function () use ($data, $createdBy) {
            $event = $this->repository->createRecord([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'] ?? $data['start_date'],
                'start_time' => $data['start_time'] ?? null,
                'end_time' => $data['end_time'] ?? null,
                'event_type' => $data['event_type'] ?? 'notice',
                'color' => $data['color'] ?? null,
                'is_all_day' => (bool) ($data['is_all_day'] ?? false),
                'created_by' => $createdBy,
            ]);

            $users = \App\Models\User::where('id', '!=', $createdBy)->get();
            foreach ($users as $user) {
                $this->notificationService->notifyUser(
                    $user->id,
                    'calendar_event',
                    'New Office Event: ' . $data['title'],
                    $data['start_date'] . ' मा ' . $data['title'] . ' इभेन्ट थपिएको छ।',
                    [
                        'event_title' => $data['title'],
                        'event_date' => $data['start_date'],
                        'event_type' => $data['event_type'] ?? 'notice',
                        'action_by_name' => \App\Models\User::find($createdBy)?->name ?? 'Admin',
                    ]
                );
            }

            return $event;
        });
    }

    public function updateEvent(int $id, array $data, int $updatedBy)
    {
        $this->repository->updateRecord([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? $data['start_date'],
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'event_type' => $data['event_type'] ?? 'notice',
            'color' => $data['color'] ?? null,
            'is_all_day' => (bool) ($data['is_all_day'] ?? false),
            'updated_by' => $updatedBy,
        ], $id);

        return $this->repository->findById($id);
    }

    public function deleteEvent(int $id)
    {
        return $this->repository->deleteRecord($id);
    }

    public function findEvent(int $id)
    {
        return $this->repository->findById($id);
    }

    public function getEventTypes(): array
    {
        return $this->repository->getEventTypes();
    }

    public function createRecord($data)
    {
        return $this->repository->createRecord($data);
    }

    public function findById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function updateRecord($data, int $id)
    {
        return $this->repository->updateRecord($id, $data);
    }

    public function deleteRecord(int $id)
    {
        return $this->repository->deleteRecord($id);
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getCurrentLoginUserId()
    {
        return auth()->user()?->id;
    }
}
