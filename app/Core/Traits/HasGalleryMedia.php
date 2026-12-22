<?php

namespace App\Core\Traits;

use App\Modules\MediaLibarary\Models\MediaLibrary;

trait HasGalleryMedia
{
    public function getGalleryMedia(string $fieldName): array
    {
        $imageIds = $this->{$fieldName};

        if (! $imageIds) {
            return [];
        }

        // If stored as JSON string
        if (is_string($imageIds)) {
            $imageIds = json_decode($imageIds, true);
        }

        if (! is_array($imageIds) || empty($imageIds)) {
            return [];
        }

        return MediaLibrary::whereIn('id', $imageIds)
            ->get()
            ->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->url,
                ];
            })
            ->toArray();
    }

    public function setGalleryMedia(string $fieldName, array $mediaIds)
    {
        $this->{$fieldName} = $mediaIds;

        return $this;
    }
}
