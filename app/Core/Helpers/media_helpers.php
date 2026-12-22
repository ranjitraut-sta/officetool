<?php

use App\Modules\MediaLibarary\Models\MediaLibrary;

/**
 * Diyeko object ya array ko media URL fetch garne function.
 *
 * Yo function object (Eloquent model ya stdClass) ra array dono handle garcha.
 * Diyeko field/property bata media ID lina garcha ra MediaLibrary ko corresponding URL return garcha.
 *
 * @param object|array $object Media ID rakheko object ya array
 * @param string $fieldName Media ID rakheko field ya property ko name
 * @return string|null Media URL return garcha (paayo bhane), nabhaye null
 */
if (!function_exists('getMediaUrlUniversal')) {
    function getMediaUrlUniversal($object, string $fieldName): ?string
    {
        $mediaId = null;

        if (!$object) return null;

        if (is_object($object)) {
            if (property_exists($object, $fieldName)) {
                $mediaId = $object->{$fieldName};
            } elseif (method_exists($object, $fieldName)) {
                $mediaId = $object->{$fieldName}();
            }
        } elseif (is_array($object) && isset($object[$fieldName])) {
            $mediaId = $object[$fieldName];
        }

        if (!$mediaId) return null;

        $media = MediaLibrary::find($mediaId);
        return $media ? $media->url : null;
    }
}
