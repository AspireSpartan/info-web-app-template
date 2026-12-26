<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class Prepare extends Command
{
    protected $signature = 'app:prepare';

    protected $description = 'Get a fresh copy ready: .env, app key, database file and tables';

    public function handle(): int
    {
        // Every step looks first, so running this again changes nothing.
        if (! file_exists(base_path('.env'))) {
            copy(base_path('.env.example'), base_path('.env'));
            $this->components->info('Created .env. Your passwords and database details go there.');

            // Start over, because the settings were read before the file existed.
            passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg(base_path('artisan')).' app:prepare', $exitCode);

            return $exitCode;
        }

        if (! config('app.key')) {
            $this->call('key:generate', ['--force' => true]);
        }

        $file = config('database.connections.sqlite.database');

        if (config('database.default') === 'sqlite' && ! file_exists($file)) {
            touch($file);
        }

        return $this->call('migrate', ['--force' => true]);
    }
}
