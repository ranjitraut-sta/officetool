<?php

namespace App\Core\Utils;

class PluginHelper
{
    public static function isPluginActive($pluginType)
    {
        // First check database for plugin status
        $plugin = \App\Modules\PluginManagement\Models\Plugin::where('lesson_type', $pluginType)
            ->where('status', 'active')
            ->first();

        if (!$plugin) {
            return false;
        }

        // Then check if class exists
        $pluginName = $plugin->service_provider;
        $pluginClass = $pluginName;

        return class_exists($pluginClass);
    }

    public static function getActivePlugins()
    {
        // Get active plugins from database
        $activePlugins = \App\Modules\PluginManagement\Models\Plugin::where('status', 'active')
            ->pluck('name')
            ->toArray();

        return $activePlugins;
    }

    public static function cleanInactivePluginData($lessonType, $pluginData)
    {
        if (!self::isPluginActive($lessonType)) {
            return null; // Return null for inactive plugins
        }

        return $pluginData;
    }
}
