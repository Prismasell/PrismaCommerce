<?php

namespace Modules\Commerce\Exceptions;

class InvalidStateTransitionException extends CommerceException
{
    public static function between(string $from, string $to): self
    {
        return new self("Invalid state transition from [{$from}] to [{$to}].");
    }
}
