<?php

namespace App\Modules\QrGenerator\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;
use Illuminate\Http\Request;

interface QrGeneratorServiceInterface extends BaseServiceInterface
{
    public function getPaginatedRecords(int $perPage = 20);
    public function createQr(array $data);
    public function updateQr(array $data, string $qrCode);
    public function deleteByQrCode(string $qrCode);
    public function toggleActive(string $qrCode);
    public function getLogs(string $qrCode, int $perPage = 50);
    public function deleteScanLogs(string $qrCode, array $logIds);
    public function recordScan(Request $request, string $qrCode);
}
