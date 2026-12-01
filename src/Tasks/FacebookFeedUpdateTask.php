<?php

namespace SunnysideUp\ShareThis\Tasks;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use SilverStripe\Dev\BuildTask;
use SilverStripe\ORM\DB;

/**
 * FacebookFeed_UpdateTask
 */
class FacebookFeedUpdateTask extends BuildTask
{
    /**
     * @var string
     */
    protected string $title = 'Update Facebook News';

    /**
     * @var string
     */
    protected static string $description = 'Checks for updates on Facebook';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $facebookPages = FacebookFeedPage::get();
        if ($facebookPages->Count()) {
            foreach ($facebookPages as $facebookPage) {
                DB::alteration_message("Facebook page #{$facebookPage->ID} '{$facebookPage->Title}' updated", 'changed');
                $facebookPage->Fetch(true);
            }
        }
        $output->writeln('COMPLETED');
        return Command::SUCCESS;
    }
}
