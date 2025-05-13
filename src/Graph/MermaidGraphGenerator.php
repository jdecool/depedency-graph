<?php

namespace JDecool\DependencyGraph\Graph;

use JDecool\DependencyGraph\Composer\Composer;

final class MermaidGraphGenerator implements GraphGenerator
{
    /**
     * @param Composer[] $dependencies
     */
    public function generate(array $dependencies): string
    {
        $graph = ["graph TD;"];

        foreach ($dependencies as $dependency) {
            $packageName = $dependency->name;
            $graph[] = "    {$this->formatPackageName($packageName)}";

            foreach ([...$dependency->require, ...$dependency->requireDev] as $require => $version) {
                $graph[] = sprintf(
                    ($dependency->requireDev[$require] ?? false) ? '    %s-->|dev|%s' : '    %s-->%s',
                    $this->formatPackageName($packageName),
                    $this->formatPackageName($require)
                );
            }
        }

        return implode(PHP_EOL, $graph);
    }

    private function formatPackageName(string $name): string
    {
        return str_replace('/', '_', $name);
    }
}
