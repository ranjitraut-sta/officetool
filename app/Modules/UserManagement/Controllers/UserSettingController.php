<?php

namespace App\Modules\UserManagement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\UserManagement\Requests\user\UserSettingRequest;
use App\Modules\UserManagement\Services\Interfaces\UserSettingServiceInterface;

class UserSettingController extends Controller
{
    protected $userSettingService;

    private string $viewPrefix = 'UserManagement::setting.';

    public function __construct(UserSettingServiceInterface $userSettingService)
    {
        $this->userSettingService = $userSettingService;
    }

    public function index()
    {
        $data['header_title'] = 'User Settings';
        $data['record'] = $this->userSettingService->getFirstRecord();

        return view($this->viewPrefix . 'index', ['data' => $data]);
    }

    public function store(UserSettingRequest $request)
    {
        $data = $request->validated();
        $prepareFeatures = $this->userSettingService->prepareFeatures($data);

        if (empty($prepareFeatures)) {
            return back()->with('error', 'No settings data received!');
        }

        return back()->with('success', 'Settings updated successfully');

    }


}
