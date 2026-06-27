<?php

namespace Modules\Plugin\Enums;

enum TrustLevel: string
{
    case Official = 'official';
    case Verified = 'verified';
    case Community = 'community';
    case Untrusted = 'untrusted';
}
