<?php

namespace App\Core\Utils;

class MediaFieldHandler
{
    /**
     * Handle one or multiple uploaded/deleted media fields.
     *
     * @param  array  $data
     * @param  string|array  $fieldNames Single field or array of fields
     * @return array
     */
    public static function handle(array $data, string|array $fieldNames): array
    {
        $fieldNames = (array) $fieldNames; // convert single to array if needed

        foreach ($fieldNames as $fieldName) {
            $deleteKey = $fieldName.'_delete';
            $mediaIdKey = $fieldName.'_media_id';

            if (!empty($data[$deleteKey]) && $data[$deleteKey] == 1) {
                $data[$fieldName] = null;
            } elseif (!empty($data[$mediaIdKey])) {
                $data[$fieldName] = $data[$mediaIdKey];
            }

            // cleanup temp keys
            unset($data[$deleteKey], $data[$mediaIdKey]);
        }

        return $data;
    }
}
