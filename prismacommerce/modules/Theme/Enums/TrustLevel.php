<?php

namespace Modules\Theme\Enums;

enum TrustLevel: string
{
    case Official = 'official';
    case Verified = 'verified';
    case Community = 'community';
    case Untrusted = 'untrusted';
}
