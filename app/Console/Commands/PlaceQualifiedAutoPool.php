<?php

namespace App\Console\Commands;

use App\Models\UserAutoPoolTree;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('auto-pool:place')]
#[Description('Place qualified members into the auto pool, earliest qualification first')]
class PlaceQualifiedAutoPool extends Command
{
    /**
     * Place qualified members who are not in the auto pool yet.
     */
    public function handle(): int
    {
        $entered = UserAutoPoolTree::placeQualified();

        $this->components->info('Entered '.$entered.' qualified members into the auto pool.');

        return self::SUCCESS;
    }
}
