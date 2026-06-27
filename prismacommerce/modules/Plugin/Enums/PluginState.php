<?php

namespace Modules\Plugin\Enums;

/**
 * Runtime state of a plugin after the manager evaluates and (attempts to) boot
 * it. Distinct from the manifest `status`, which is the author's declared
 * intent.
 */
enum PluginState: string
{
    case Booted = 'booted';
    case Inactive = 'inactive';
    case Disabled = 'disabled';
    case Incompatible = 'incompatible';
    case MissingDependency = 'missing-dependency';
    case Errored = 'errored';
}
