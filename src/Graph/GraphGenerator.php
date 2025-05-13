<?php

namespace JDecool\DependencyGraph\Graph;

use JDecool\DependencyGraph\Composer\Composer;

interface GraphGenerator
{
    /**
     * @param Composer[] $dependencies
     * @return string
     */
    public function generate(array $dependencies): string;
}
