<?php

namespace Modules\Plugin\Data;

use Modules\Plugin\Enums\PluginState;

final readonly class PluginDiagnostic
{
    public function __construct(
        public string $slug,
        public PluginState $state,
        public ?string $message = null,
    ) {}

    public function isBooted(): bool
    {
        return $this->state === PluginState::Booted;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'slug' => $this->slug,
            'state' => $this->state->value,
            'message' => $this->message,
        ];
    }
}
