<?php

namespace Modules\Commerce\Exceptions;

use RuntimeException;

/**
 * Base type for all commerce domain exceptions. Commerce modules and plugins
 * throw subclasses of this so callers can catch commerce failures uniformly.
 */
class CommerceException extends RuntimeException {}
