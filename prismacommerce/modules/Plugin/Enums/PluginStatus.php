<?php

namespace Modules\Plugin\Enums;

enum PluginStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Disabled = 'disabled';

    /**
     * Only active plugins are eligible to boot. Inactive plugins are installed
     * but not running; disabled plugins are explicitly switched off.
     */
    public function isBootable(): bool
    {
        return $this === self::Active;
    }
}
