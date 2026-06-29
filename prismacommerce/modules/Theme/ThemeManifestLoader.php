<?php

namespace Modules\Theme;

use Illuminate\Filesystem\Filesystem;
use Modules\Theme\Data\ThemeManifest;
use Modules\Theme\Exceptions\InvalidThemeManifestException;

class ThemeManifestLoader
{
    public function __construct(
        private readonly Filesystem $files,
    ) {}

    /**
     * @param  array<int, string>  $allowedCapabilities
     */
    public function load(string $manifestPath, array $allowedCapabilities): ThemeManifest
    {
        $contents = $this->files->get($manifestPath);
        $data = json_decode($contents, true);

        if (! is_array($data)) {
            throw InvalidThemeManifestException::invalidJson($manifestPath);
        }

        return ThemeManifest::fromArray($data, dirname($manifestPath), $allowedCapabilities);
    }
}
