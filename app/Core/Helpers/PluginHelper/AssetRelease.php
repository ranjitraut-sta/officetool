<?php

if (!function_exists('plugin_asset')) {
    function plugin_asset($plugin, $path)
    {
        return asset("plugins/{$plugin}/{$path}");
    }
}
