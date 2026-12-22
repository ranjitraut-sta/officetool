<?php

namespace App\Modules\Setting\Controllers;

use App\Core\Http\BaseCrudController;
use App\Modules\Setting\Class\SMTPConfigure;
use App\Modules\Setting\Models\Setting;
use App\Modules\Setting\Services\Interfaces\SettingServiceInterface;
use App\Modules\Setting\Services\Interfaces\SMTPConfigureServiceInterface;
use Illuminate\Http\Request;

class SMTPConfigureController extends BaseCrudController
{
    protected string $viewPrefix = "setting::smtp.";
    protected string $routePrefix = 'smtp.';
    protected string $entityName = 'SMTP Configure';
    protected $settingService;

    public function __construct(SMTPConfigureServiceInterface $service, SettingServiceInterface $settingService)
    {
        $this->service = $service;
        $this->settingService = $settingService;
    }

    public function index()
    {
        $data['record'] = Setting::first();
        $data['header_title'] = 'SMTP Configure';
        return view($this->viewPrefix . 'index', ['data' => $data]);
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $prepare = $this->settingService->prepareFeatures($data);

        if (empty($prepare)) {
            return back()->with('error', 'No data to update.');
        }

        // Save database settings if needed
        SMTPConfigure::updateEnv(
            $data['features']['smtp'] ?? []
        );

        return redirect()
            ->route($this->routePrefix . 'index')
            ->with('success', 'SMTP Configure successfully.');
    }

}
