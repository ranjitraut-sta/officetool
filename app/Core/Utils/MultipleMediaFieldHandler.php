<?php

namespace App\Core\Utils;

class MultipleMediaFieldHandler
{
    /**
     * Handle multiple media fields (JSON arrays)
     */
    public static function handle(array $data, string|array $fieldNames): array
    {
        $fieldNames = (array) $fieldNames;

        foreach ($fieldNames as $fieldName) {
            $deleteKey = $fieldName.'_delete';      // Full delete flag (delete all)
            $deletedKey = $fieldName.'_deleted';    // Specific deleted IDs (comma-separated)

            // ✅ Option 1: Full delete flag present → empty array
            if (! empty($data[$deleteKey]) && $data[$deleteKey] == 1) {
                $data[$fieldName] = [];
            }
            // ✅ Option 2: If field exists and is array → process it
            elseif (isset($data[$fieldName]) && is_array($data[$fieldName])) {
                // Clean and get unique integer IDs
                $currentIds = array_values(
                    array_unique(
                        array_filter(
                            array_map('intval', $data[$fieldName])
                        )
                    )
                );

                // ✅ Remove deleted IDs if present
                if (! empty($data[$deletedKey])) {
                    $deletedIds = array_map('intval',
                        array_filter(
                            explode(',', $data[$deletedKey])
                        )
                    );

                    // Remove deleted IDs from current IDs
                    $currentIds = array_values(
                        array_diff($currentIds, $deletedIds)
                    );
                }

                $data[$fieldName] = $currentIds;
            }
            // ✅ Option 3: Field not present or empty
            else {
                $data[$fieldName] = [];
            }

            // Cleanup temp keys
            unset($data[$deleteKey], $data[$deletedKey]);
        }

        return $data;
    }

    /**
     * Get deleted media IDs from request
     */
    public static function getDeletedIds(array $data, string $fieldName): array
    {
        $deletedKey = $fieldName.'_deleted';

        if (empty($data[$deletedKey])) {
            return [];
        }

        return array_map('intval',
            array_filter(
                explode(',', $data[$deletedKey])
            )
        );
    }
}
