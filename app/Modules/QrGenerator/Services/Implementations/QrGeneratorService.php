<?php

namespace App\Modules\QrGenerator\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\QrGenerator\Models\QrRecord;
use App\Modules\QrGenerator\Repositories\Interfaces\QrRecordRepositoryInterface;
use App\Modules\QrGenerator\Services\Interfaces\QrGeneratorServiceInterface;
use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QrGeneratorService extends BaseService implements QrGeneratorServiceInterface
{
    public function __construct(QrRecordRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginatedRecords(int $perPage = 20)
    {
        return $this->repository->paginateLatest($perPage);
    }

    public function createQr(array $data)
    {
        $data['qr_code'] = ! empty($data['qr_code'] ?? null)
            ? trim($data['qr_code'])
            : Str::upper(Str::random(20));
        $data['created_by'] = auth()->id();
        $data['is_active'] = true;
        $data = $this->prepareExpiresAt($data);

        return $this->repository->createRecord($data);
    }

    public function updateQr(array $data, string $qrCode)
    {
        $record = $this->repository->findByQrCode($qrCode);

        if (empty($data['qr_code'] ?? null)) {
            unset($data['qr_code']);
        } else {
            $data['qr_code'] = trim($data['qr_code']);
        }

        $data = $this->prepareExpiresAt($data);

        return $this->repository->updateRecord($record->id, $data);
    }

    public function deleteByQrCode(string $qrCode)
    {
        $record = $this->repository->findByQrCode($qrCode);

        return $this->repository->deleteRecord($record->id);
    }

    public function toggleActive(string $qrCode)
    {
        return $this->repository->toggleActive($qrCode);
    }

    public function getLogs(string $qrCode, int $perPage = 50)
    {
        $record = $this->repository->findByQrCode($qrCode);
        $logs = $record->scanLogs()->latest('scanned_at')->paginate($perPage);

        return [$record, $logs];
    }

    public function recordScan(Request $request, string $qrCode)
    {
        $record = $this->repository->findActiveByQrCode($qrCode);

        DB::transaction(function () use ($request, $record) {
            $record->refresh();

            if (! $record->is_active) {
                abort(404, 'QR code not found.');
            }

            if ($record->isExpired()) {
                abort(410, 'This QR code has expired.');
            }

            if ($record->hasReachedScanLimit()) {
                abort(403, 'This QR code has reached its maximum scan limit.');
            }

            $record->increment('scan_count');

            $record->scanLogs()->create([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'device_type' => $this->detectDeviceType($request->userAgent()),
                'referrer' => $request->headers->get('referer'),
                'scanned_at' => now(),
            ]);
        });

        return $record;
    }

    public function deleteScanLogs(string $qrCode, array $logIds)
    {
        $record = $this->repository->findByQrCode($qrCode);

        return DB::transaction(function () use ($record, $logIds) {
            $deleted = $this->repository->deleteScanLogs($record->id, $logIds);

            if ($deleted > 0) {
                $record->decrement('scan_count', $deleted);
                $record->refresh();

                if ($record->scan_count < 0) {
                    $record->update(['scan_count' => 0]);
                }
            }

            return $deleted;
        });
    }

    private function prepareExpiresAt(array $data): array
    {
        if (! array_key_exists('expires_at', $data)) {
            return $data;
        }

        if (empty($data['expires_at'])) {
            $data['expires_at'] = null;

            return $data;
        }

        $expiresAt = $data['expires_at'] instanceof DateTimeInterface
            ? Carbon::instance($data['expires_at'])
            : Carbon::parse($data['expires_at'], QrRecord::LOCAL_TIMEZONE);

        $data['expires_at'] = $expiresAt->setTimezone(config('app.timezone', 'UTC'));

        return $data;
    }

    private function detectDeviceType(?string $userAgent): string
    {
        $userAgent = strtolower((string) $userAgent);

        if (str_contains($userAgent, 'tablet') || str_contains($userAgent, 'ipad')) {
            return 'tablet';
        }

        if (str_contains($userAgent, 'mobile') || str_contains($userAgent, 'android') || str_contains($userAgent, 'iphone')) {
            return 'mobile';
        }

        return 'desktop';
    }
}
