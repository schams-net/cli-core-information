<?php
declare(strict_types=1);

/*
 * TYPO3 Core Information
 * @author Michael Schams | https://schams.net
 */

namespace SchamsNet\CliCoreInformation\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Information\Typo3Version;

class VersionCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln((new Typo3Version())->getVersion());
        return Command::SUCCESS;
    }
}
