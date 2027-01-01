<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Tea\TeaShelf;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('tea:suggest {--evening : Only teas without caffeine}')]
#[Description('Suggests a tea for the undecided')]
final class SuggestTea extends Command
{
    public function handle(TeaShelf $shelf): int
    {
        $teas = $shelf->all(withoutCaffeine: (bool) $this->option('evening'));
        if ($teas === []) {
            $this->error('The shelf is empty.');

            return self::FAILURE;
        }
        $tea = $teas[array_rand($teas)];
        $this->info("How about {$tea['name']}? Let it stand for {$tea['minutes']} minutes.");

        return self::SUCCESS;
    }
}
