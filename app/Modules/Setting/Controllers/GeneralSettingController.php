<?php

namespace App\Modules\Setting\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Setting\Requests\SettingCreateUpdateRequest;
use App\Modules\Setting\Requests\SettingFeatureRequest;
use App\Modules\Setting\Services\Interfaces\SettingServiceInterface;

class GeneralSettingController extends Controller
{
    protected $settingService;

    public function __construct(SettingServiceInterface $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        $data['header_title'] = 'Setting';
        $data['setting'] = $this->settingService->getByLanguage();
        $data['global_setting'] = $this->settingService->getGlobalSettings();

        return view('setting::setting.create', ['data' => $data]);
    }

    public function update(SettingCreateUpdateRequest $request, $id)
    {
        $this->settingService->updateSettings($request->validated(), $id);

        return redirect()->back()->with('success', 'settings updated successfully.');
    }

    public function features()
    {
        $data = $this->settingService->prepareSettings();

        return view('setting::setting.feature', ['data' => $data]);
    }

    public function storeFeatures(SettingFeatureRequest $request)
    {
        $data = $request->validated();
        $prepareFeatures = $this->settingService->prepareFeatures($data);
        if (empty($prepareFeatures)) {
            return back()->with('error', 'No settings data received!');
        }

        return back()->with('success', 'Settings updated successfully');
    }

}
