<?php

declare(strict_types=1);

namespace JDecool\DependencyGraph\Composer;

use LogicException;
use SplFileInfo;

readonly class Composer
{
    public static function fromFile(SplFileInfo $file): self
    {
        $composer = json_decode(
            file_get_contents($file->getPathname()) ?: throw new \RuntimeException('Failed to read file ' . $file->getPathname()),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($composer)) {
            throw new \RuntimeException('Failed to parse composer.json file ' . $file->getPathname());
        }

        if (empty($composer['name'])) {
            throw new LogicException();
        }

        return new self(
            $composer['name'] ?? $file->getPathname(), // @phpstan-ignore-line
            $composer['require'] ?? [], // @phpstan-ignore-line
            $composer['require-dev'] ?? [], // @phpstan-ignore-line
        );
    }

    /**
     * @param string $name
     * @param array<string, string> $require
     * @param array<string, string> $requireDev
     */
    public function __construct(
        public string $name,
        public array $require,
        public array $requireDev,
    ) {
    }

    public function filterDependencies(string $pattern): self
    {
        $filteredRequire = array_filter($this->require, fn (string $package) => str_contains($package, $pattern), ARRAY_FILTER_USE_KEY);
        $filteredRequireDev = array_filter($this->requireDev, fn (string $package) => str_contains($package, $pattern), ARRAY_FILTER_USE_KEY);

        return new self($this->name, $filteredRequire, $filteredRequireDev);
    }

    public function excludeDependencies(string $pattern): self
    {
        $filteredRequire = array_filter($this->require, fn (string $package) => !str_contains($package, $pattern), ARRAY_FILTER_USE_KEY);
        $filteredRequireDev = array_filter($this->requireDev, fn (string $package) => !str_contains($package, $pattern), ARRAY_FILTER_USE_KEY);

        return new self($this->name, $filteredRequire, $filteredRequireDev);
    }
}
