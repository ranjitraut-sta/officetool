<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class ShareButtons extends Component
{
    public string $entityType;

    public int|string $entityId;

    public ?string $title;

    public function __construct(string $entityType, $entityId, ?string $title = null)
    {
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        $this->title = $title;
    }

    public function render()
    {
        return view('components.ui.share-buttons');
    }
}
