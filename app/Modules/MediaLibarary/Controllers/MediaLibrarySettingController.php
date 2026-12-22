<?php

namespace App\Modules\MediaLibarary\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\MediaLibarary\Requests\MediaSettingRequest;
use App\Modules\MediaLibarary\Services\Interfaces\MediaLibrarySettingServiceInterface;
use Illuminate\Http\Request;

class MediaLibrarySettingController extends Controller
{
    protected $mediaSettingService;
    private string $viewPrefix = 'medialibarary::setting.';

    public function __construct(MediaLibrarySettingServiceInterface $mediaSettingService)
    {
        $this->mediaSettingService = $mediaSettingService;
    }

    public function index()
    {
        $data['record'] = $this->mediaSettingService->getFirstRecord();

        return view($this->viewPrefix . 'index', ['data' => $data]);
    }

    public function store(MediaSettingRequest $request)
    {
        $data = $request->validated();
        $prepareFeatures = $this->mediaSettingService->prepareFeatures($data);

        if (empty($prepareFeatures)) {
            return back()->with('error', 'No settings data received!');
        }

        return back()->with('success', 'Settings updated successfully');

    }


}
