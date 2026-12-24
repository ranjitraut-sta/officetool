<?php

namespace App\Modules\CalendarManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface CalendarEventRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateEvents(int $perPage, array $filters = []);
    public function getEventsForRange(string $startDate, string $endDate);
    public function findForUser(int $userId, int $eventId);
    public function getEventTypes(): array;
}
