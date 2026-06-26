<?php

namespace Modules\Settings\Contracts;

interface SettingsExporterContract
{
    /**
     * Export every registered setting with its current value and metadata.
     * Secrets are never present because secret-like settings cannot be
     * registered or stored.
     *
     * @return array<string, array<string, mixed>>
     */
    public function export(): array;
}
