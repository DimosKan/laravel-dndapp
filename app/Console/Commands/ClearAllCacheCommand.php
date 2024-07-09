<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearAllCacheCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clearall';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'clears all the caches';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Execute the commands
        $this->call('config:clear');
        //$this->call('config:cache');
        $this->call('cache:clear');
        $this->call('view:clear');
        $this->call('route:clear');

        // Display custom message
        $this->info('All the cache data got cleared');
        return Command::SUCCESS;
    }
}
