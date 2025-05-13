<?php

namespace JDecool\DependencyGraph\Command;

use JDecool\DependencyGraph\Composer\Composer;
use JDecool\DependencyGraph\Graph\GraphGenerator;
use LogicException;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Console\Attribute\AsCommand;
use SplFileInfo;

#[AsCommand(
    name: 'generate',
    description: 'Generate PHP composer dependency graph',
)]
final class GenerateCommand extends Command
{
    public function __construct(
        private readonly GraphGenerator $graphGenerator,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('folders', InputArgument::IS_ARRAY);
        $this->addOption('filter', 'f', InputOption::VALUE_IS_ARRAY | InputOption::VALUE_OPTIONAL, 'Filter dependencies by pattern (require or requireDev)');
        $this->addOption('exclude', 'e', InputOption::VALUE_IS_ARRAY | InputOption::VALUE_OPTIONAL, 'Exclude dependencies by pattern');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var string[] $folders */
        $folders = $input->getArgument('folders');

        $dependencies = [];
        foreach ($this->getComposerJsonFiles($folders) as $file) {
            try {
                $composer = Composer::fromFile(new \SplFileInfo($file->getPathname()));
            } catch (LogicException) {
                continue;
            }

            /** @var string[] */
            $filters = $input->getOption('filter') ?: [];
            foreach ($filters as $filter) {
                $composer = $composer->filterDependencies($filter);
            }

            /** @var string[] */
            $excludes = $input->getOption('exclude') ?: [];
            foreach ($excludes as $exclude) {
                if (str_contains($composer->name, $exclude)) {
                    continue 2;
                }

                $composer = $composer->excludeDependencies($exclude);
            }

            $dependencies[] = $composer;
        }

        $graph = $this->graphGenerator->generate($dependencies);
        $output->writeln($graph);

        return Command::SUCCESS;
    }

    /**
     * @param string[] $folders
     *
     * @return iterable<SplFileInfo>
     */
    private function getComposerJsonFiles(array $folders): iterable
    {
        $finder = new Finder();
        $finder->files()->name('composer.json')->in($folders)->exclude('vendor');

        foreach ($finder as $file) {
            yield $file;
        }
    }
}
