<?php

namespace App\Modules\Setting\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\Setting\Models\Setting;
use App\Modules\Setting\Repositories\Interfaces\SettingRepositoryInterface;
use Illuminate\Support\Facades\DB;

class SettingRepository extends BaseRepository implements SettingRepositoryInterface
{
    protected $model;

    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    private function getLanguage()
    {
        return session('language', 'en'); // FIXED CONSISTENCY
    }

    public function getFirstData()
    {
        return $this->model->first();
    }

    public function getByLanguage()
    {
        return $this->model
            ->where('language', $this->getLanguage())
            ->first();
    }

    public function getGlobalSettings()
    {
        return $this->model->first();
    }

    /**
     * MAIN CLEAN MERGED SETTINGS
     */
    public function getCombinedSettings()
    {
        $lang = $this->getLanguage();

        $langSetting = $this->model
            ->where('language', $lang)
            ->first();

        $global = $this->model->first();

        if (!$langSetting) {
            $langSetting = new Setting();
            $langSetting->language = $lang;
        }

        if ($global) {
            foreach ($this->model->getGlobalFields() as $field) {
                $langSetting->$field = $global->$field;
            }
        }

        return $langSetting;
    }

    public function createLanguageSetting($language)
    {
        return $this->model->create([
            'language' => $language,
        ]);
    }

    public function updateLanguageSetting($setting, $data)
    {
        return $setting->update([
            'site_name' => $data['site_name'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'helpline' => $data['helpline'] ?? null,
            'tagline' => $data['tagline'] ?? null,
            'achievement_title' => $data['achievement_title'] ?? null,
            'opening_time' => $data['opening_time'] ?? null,
            'closing_time' => $data['closing_time'] ?? null,
            'default_participants' => $data['default_participants'] ?? null,
            'year_of_experience' => $data['year_of_experience'] ?? null,
            'support_1' => $data['support_1'] ?? null,
            'support_2' => $data['support_2'] ?? null,
            'show_all_page' => 1,
            'accept_multiple' => 1,
        ]);
    }

    public function createGlobalSetting()
    {
        return $this->model->create([
            'language' => 'global'
        ]);
    }

    public function updateGlobalSetting($id, $data)
    {
        $setting = $this->model->findOrFail($id);

        $setting->update(
            array_filter($data, function ($key) {
                return in_array($key, $this->model->getFillable());
            }, ARRAY_FILTER_USE_KEY)
        );

        return $setting;
    }

    public function prepareFeatures(array $features, $settingId)
    {
        Setting::updateOrCreate(
            ['id' => $settingId],
            [
                'features' => $features
            ]
        );

        return $features;
    }

    public function getTotalUserInSystem()
    {
        return DB::table('users')->count();
    }

    public function getTotalFiles()
    {
        return DB::table('media_library')->count();
    }

    public function getTotalFileSize()
    {
        $bytes = DB::table('media_library')->sum('file_size');

        return round($bytes / 1048576, 2); // MB
    }
}
