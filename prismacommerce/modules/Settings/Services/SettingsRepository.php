<?php

namespace Modules\Settings\Services;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Modules\Settings\Contracts\SettingsRegistryContract;
use Modules\Settings\Contracts\SettingsRepositoryContract;
use Modules\Settings\Exceptions\SettingValueException;
use Modules\Settings\Models\Setting;
use Modules\Settings\Support\SecretGuard;
use Modules\Settings\Support\SettingTypeValidator;

class SettingsRepository implements SettingsRepositoryContract
{
    private const CACHE_KEY = 'prisma.settings.values';

    public function __construct(
        private readonly SettingsRegistryContract $registry,
        private readonly CacheRepository $cache,
    ) {}

    public function has(string $key): bool
    {
        return $this->registry->has($key);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        if (! $this->registry->has($key)) {
            throw SettingValueException::unknownKey($key);
        }

        return $this->all()[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $definition = $this->registry->get($key);

        if ($definition === null) {
            throw SettingValueException::unknownKey($key);
        }

        if (SecretGuard::isSecretLikeKey($key) || SecretGuard::looksLikeSecret($value)) {
            throw SettingValueException::secretLikeValue($key);
        }

        if (! SettingTypeValidator::validate($definition->type, $value)) {
            throw SettingValueException::invalidValue($key, $definition->type);
        }

        $cast = SettingTypeValidator::cast($definition->type, $value);

        Setting::query()->updateOrCreate(
            ['store_id' => 0, 'key' => $key],
            ['group' => $definition->group, 'value' => json_encode($cast)],
        );

        $this->cache->forget(self::CACHE_KEY);
    }

    public function forget(string $key): void
    {
        Setting::query()->where('store_id', 0)->where('key', $key)->delete();

        $this->cache->forget(self::CACHE_KEY);
    }

    public function all(): array
    {
        return $this->cache->rememberForever(self::CACHE_KEY, fn (): array => $this->resolve());
    }

    public function public(): array
    {
        return array_intersect_key($this->all(), $this->registry->publicDefinitions());
    }

    /**
     * @return array<string, mixed>
     */
    private function resolve(): array
    {
        $values = [];

        foreach ($this->registry->all() as $key => $definition) {
            $values[$key] = $definition->default;
        }

        foreach (Setting::query()->where('store_id', 0)->get() as $row) {
            $definition = $this->registry->get($row->key);

            if ($definition === null) {
                continue;
            }

            $values[$row->key] = SettingTypeValidator::cast(
                $definition->type,
                json_decode((string) $row->value, true),
            );
        }

        return $values;
    }
}
