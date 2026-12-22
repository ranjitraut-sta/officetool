<?php

namespace App\Modules\QrGenerator\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface QrRecordRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateLatest(int $perPage = 20);
    public function findByQrCode(string $qrCode);
    public function findActiveByQrCode(string $qrCode);
    public function toggleActive(string $qrCode);
    public function deleteScanLogs(int $qrRecordId, array $logIds = []);
}
