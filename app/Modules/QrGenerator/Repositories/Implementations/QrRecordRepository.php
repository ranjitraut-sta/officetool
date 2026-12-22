<?php

namespace App\Modules\QrGenerator\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\QrGenerator\Models\QrRecord;
use App\Modules\QrGenerator\Repositories\Interfaces\QrRecordRepositoryInterface;

class QrRecordRepository extends BaseRepository implements QrRecordRepositoryInterface
{
    public function __construct(QrRecord $model)
    {
        parent::__construct($model);
    }

    public function paginateLatest(int $perPage = 20)
    {
        return $this->model->withCount('scanLogs')->latest()->paginate($perPage);
    }

    public function findByQrCode(string $qrCode)
    {
        return $this->model->where('qr_code', $qrCode)->firstOrFail();
    }

    public function findActiveByQrCode(string $qrCode)
    {
        return $this->model->where('qr_code', $qrCode)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function toggleActive(string $qrCode)
    {
        $record = $this->findByQrCode($qrCode);
        $record->update(['is_active' => !$record->is_active]);

        return $record;
    }

    public function deleteScanLogs(int $qrRecordId, array $logIds = [])
    {
        $query = $this->model->findOrFail($qrRecordId)->scanLogs();

        if (!empty($logIds)) {
            $query->whereIn('id', $logIds);
        }

        return $query->delete();
    }
}
