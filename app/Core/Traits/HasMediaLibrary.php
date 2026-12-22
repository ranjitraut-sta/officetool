<?php

namespace App\Core\Traits;

use App\Modules\MediaLibarary\Models\MediaLibrary;

trait HasMediaLibrary
{
    public function getMediaUrl($fieldName)
    {
        $mediaId = $this->{$fieldName};
        if (!$mediaId) return null;

        $media = MediaLibrary::find($mediaId);
        return $media ? $media->url : null;
    }

    public function getMedia($fieldName)
    {
        $mediaId = $this->{$fieldName};
        if (!$mediaId) return null;

        return MediaLibrary::find($mediaId);
    }

    public function setMedia($fieldName, $mediaId)
    {
        $this->{$fieldName} = $mediaId;
        return $this;
    }

    public function getMediaUrlFlexible($fieldName)
    {
        $mediaId = null;

        // Check if this is a model instance (has property directly)
        if (property_exists($this, $fieldName)) {
            $mediaId = $this->{$fieldName};
        }
        // If stdClass or array
        elseif (is_array($this) && isset($this[$fieldName])) {
            $mediaId = $this[$fieldName];
        } elseif ($this instanceof \stdClass && isset($this->{$fieldName})) {
            $mediaId = $this->{$fieldName};
        }

        if (!$mediaId) return null;

        $media = MediaLibrary::find($mediaId);
        return $media ? $media->url : null;
    }
}
