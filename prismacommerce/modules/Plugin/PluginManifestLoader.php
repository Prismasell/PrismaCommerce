<?php

namespace Modules\Plugin;

use Illuminate\Filesystem\Filesystem;
use Modules\Plugin\Data\PluginManifest;
use Modules\Plugin\Exceptions\InvalidPluginManifestException;

class PluginManifestLoader
{
    public function __construct(
        private readonly Filesystem $files,
    ) {}

    /**
     * @param  array<int, string>  $allowedCapabilities
     */
    public function load(string $manifestPath, array $allowedCapabilities): PluginManifest
    {
        $contents = $this->files->get($manifestPath);
        $data = json_decode($contents, true);

        if (! is_array($data)) {
            throw InvalidPluginManifestException::invalidJson($manifestPath);
        }

        return PluginManifest::fromArray($data, dirname($manifestPath), $allowedCapabilities);
    }
}
