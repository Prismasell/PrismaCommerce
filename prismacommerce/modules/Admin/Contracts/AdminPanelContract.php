<?php

namespace Modules\Admin\Contracts;

interface AdminPanelContract
{
    public function id(): string;

    public function path(): string;

    public function label(): string;

    /**
     * @return array<int, string>
     */
    public function permissions(): array;

    /**
     * @return array<string, mixed>
     */
    public function diagnostics(): array;
}
