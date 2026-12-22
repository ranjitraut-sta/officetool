<?php

namespace App\Modules\LeaveManagement\DTOs;

use App\Core\DTOs\BaseDto;

class LeaveRequestDTO extends BaseDto
{
    public int $leave_type_id;
    public string $start_date;
    public string $end_date;
    public $start_half_day = false;
    public $end_half_day = false;
    public ?string $reason = null;

    public function toArray(): array
    {
        return [
            'leave_type_id' => $this->leave_type_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'start_half_day' => $this->start_half_day,
            'end_half_day' => $this->end_half_day,
            'reason' => $this->reason,
        ];
    }
}