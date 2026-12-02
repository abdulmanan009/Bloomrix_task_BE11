<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class PortalWelcome extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:welcome {name=Visitor : Name of the person to greet}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display a welcome message for the company portal';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->argument('name');
        $appName = config('app.name');

        $this->info("Welcome, {$name}, to {$appName}!");
        $this->line('Environment: ' . app()->environment());

        Log::info('Custom Artisan command app:welcome executed.', [
            'name' => $name,
            'app' => $appName,
        ]);

        return self::SUCCESS;
    }
}
