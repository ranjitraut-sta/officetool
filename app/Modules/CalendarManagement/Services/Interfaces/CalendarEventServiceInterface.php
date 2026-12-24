<?php

namespace App\Modules\CalendarManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface CalendarEventServiceInterface extends BaseServiceInterface
{
    public function getAllEvents(array $filters, int $perPage);
    public function getEventsForRange(string $startDate, string $endDate);
    public function createEvent(array $data, int $createdBy);
    public function updateEvent(int $id, array $data, int $updatedBy);
    public function deleteEvent(int $id);
    public function findEvent(int $id);
    public function getEventTypes(): array;
}
