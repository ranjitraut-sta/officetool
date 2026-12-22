<?php

namespace App\Modules\QrGenerator\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\QrGenerator\Services\Interfaces\QrGeneratorServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\HttpException;

class QrGeneratorController extends Controller
{
    protected QrGeneratorServiceInterface $service;

    public function __construct(QrGeneratorServiceInterface $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $qrRecords = $this->service->getPaginatedRecords(20);

        return view('qrgenerator::index', compact('qrRecords'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateQrData($request);

        $qrRecord = $this->service->createQr($validated);

        return redirect()
            ->route('qrgenerator.index')
            ->with('success', 'QR created. Scan URL: '.route('qrgenerator.scan', $qrRecord->qr_code));
    }

    public function update(Request $request, string $qrCode)
    {
        $validated = $this->validateQrData($request, $qrCode);

        $this->service->updateQr($validated, $qrCode);

        return redirect()
            ->route('qrgenerator.index')
            ->with('success', 'QR code updated successfully.');
    }

    public function destroy(string $qrCode)
    {
        $this->service->deleteByQrCode($qrCode);

        return redirect()
            ->route('qrgenerator.index')
            ->with('success', 'QR code deleted successfully.');
    }

    public function scan(Request $request, string $qrCode)
    {
        try {
            $qrRecord = $this->service->recordScan($request, $qrCode);
        } catch (HttpException $e) {
            if ($e->getStatusCode() === 410) {
                return response()->view('qrgenerator::message', [
                    'title' => 'QR Code Expired',
                    'message' => 'Sorry, this QR code has expired and is no longer available. Please contact the organisation for an updated QR code.',
                ], 410);
            }

            if ($e->getStatusCode() === 403) {
                return response()->view('qrgenerator::message', [
                    'title' => 'Scan Limit Reached',
                    'message' => 'Sorry, this QR code has reached its maximum scan limit and can no longer be used. Please contact the organisation for help.',
                ], 403);
            }

            throw $e;
        }

        return redirect()->away($qrRecord->target_url);
    }

    public function logs(string $qrCode)
    {
        [$qrRecord, $logs] = $this->service->getLogs($qrCode, 50);

        return view('qrgenerator::logs', compact('qrRecord', 'logs'));
    }

    public function toggle(string $qrCode)
    {
        $this->service->toggleActive($qrCode);

        return redirect()->route('qrgenerator.index');
    }

    public function deleteLog(string $qrCode, int $logId)
    {
        $this->service->deleteScanLogs($qrCode, [$logId]);

        return redirect()
            ->route('qrgenerator.logs', $qrCode)
            ->with('success', 'Scan history record deleted successfully.');
    }

    public function deleteLogs(Request $request, string $qrCode)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $deleted = $this->service->deleteScanLogs($qrCode, $validated['ids']);

        return redirect()
            ->route('qrgenerator.logs', $qrCode)
            ->with('success', $deleted.' scan history record(s) deleted successfully.');
    }

    private function validateQrData(Request $request, ?string $currentQrCode = null): array
    {
        $uniqueQrCode = Rule::unique('qr_records', 'qr_code');

        if ($currentQrCode !== null) {
            $uniqueQrCode->ignore($currentQrCode, 'qr_code');
        }

        return $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'target_url' => ['required', 'url', 'max:2048'],
            'qr_code' => ['nullable', 'string', 'max:100', 'alpha_dash', $uniqueQrCode],
            'expires_at' => ['nullable', 'date'],
            'max_scans' => ['nullable', 'integer', 'min:1'],
        ]);
    }
}
