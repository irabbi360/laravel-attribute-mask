<?php

namespace Irabbi360\LaravelAttributeMask\Commands;

use Illuminate\Console\Command;

class LaravelAttributeMaskCommand extends Command
{
    public $signature = 'laravel-attribute-mask';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
