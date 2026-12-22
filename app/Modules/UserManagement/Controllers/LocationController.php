<?php

namespace App\Modules\UserManagement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\UserManagement\Models\District;
use App\Modules\UserManagement\Models\Municipality;

class LocationController extends Controller
{
    public function getDistricts($province_id)
    {
        return District::where('province_id', $province_id)->orderBy('name')->get();
    }

    public function getMunicipalities($district_id)
    {
        return Municipality::where('district_id', $district_id)->orderBy('name')->get();
    }
}
