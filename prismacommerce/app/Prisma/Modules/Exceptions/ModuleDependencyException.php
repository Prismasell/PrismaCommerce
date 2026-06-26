<?php

namespace App\Prisma\Modules\Exceptions;

use RuntimeException;

class ModuleDependencyException extends RuntimeException
{
    /**
     * @param  array<int, string>  $cycle
     */
    public static function circularDependency(array $cycle): self
    {
        $chain = implode(' -> ', $cycle);

        return new self("Circular module dependency detected: [{$chain}].");
    }

    public static function missingDependency(string $slug, string $dependency): self
    {
        return new self("Module [{$slug}] depends on [{$dependency}], which is not registered or enabled.");
    }
}
