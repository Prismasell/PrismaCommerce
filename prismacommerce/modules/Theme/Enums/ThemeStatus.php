<?php

namespace Modules\Theme\Enums;

enum ThemeStatus: string
{
    case Available = 'available';
    case Disabled = 'disabled';

    /**
     * Only available themes may be activated or previewed.
     */
    public function isActivatable(): bool
    {
        return $this === self::Available;
    }
}
