<?php

namespace Modules\Settings\Services;

use Modules\Settings\Contracts\SettingsExporterContract;
use Modules\Settings\Contracts\SettingsRegistryContract;
use Modules\Settings\Contracts\SettingsRepositoryContract;

class SettingsExporter implements SettingsExporterContract
{
    public function __construct(
        private readonly SettingsRegistryContract $registry,
        private readonly SettingsRepositoryContract $repository,
    ) {}

    public function export(): array
    {
        $values = $this->repository->all();
        $export = [];

        foreach ($this->registry->all() as $key => $definition) {
            $export[$key] = [
                'group' => $definition->group,
                'type' => $definition->type,
                'public' => $definition->public,
                'version' => $definition->version,
                'value' => $values[$key] ?? $definition->default,
            ];
        }

        return $export;
    }
}
