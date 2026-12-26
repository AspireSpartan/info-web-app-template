<?php

namespace App\Console\Commands;

use App\Support\DatabaseCopier;
use App\Support\EnvFile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

use function Laravel\Prompts\select;

class UseDatabase extends Command
{
    private const DATABASES = [
        'sqlite' => 'SQLite (a file on this computer)',
        'mysql' => 'MySQL or MariaDB',
        'pgsql' => 'PostgreSQL',
        'supabase' => 'Supabase (PostgreSQL in the cloud)',
    ];

    protected $signature = 'app:use-database
        {database? : sqlite, mysql, pgsql or supabase}
        {--copy : Also copy all data from the database in use now}';

    protected $description = 'Switch the site to another database';

    public function handle(EnvFile $env, DatabaseCopier $copier): int
    {
        $to = $this->argument('database') ?? select('Which database should the site use?', self::DATABASES);
        $from = config('database.default');

        if (! isset(self::DATABASES[$to])) {
            $this->components->error("\"$to\" is not a choice. Use one of: ".implode(', ', array_keys(self::DATABASES)).'.');

            return self::FAILURE;
        }

        if ($this->option('copy') && $to === $from) {
            $this->components->error('The site already uses that database, so there is nothing to copy.');

            return self::FAILURE;
        }

        $file = config('database.connections.sqlite.database');

        if ($to === 'sqlite' && $file !== ':memory:' && ! file_exists($file)) {
            touch($file);
        }

        // Nothing is switched until the new database has answered and is ready.
        try {
            $env->path();
            DB::connection($to)->getPdo();
        } catch (Throwable $error) {
            $this->components->error('Could not switch to '.self::DATABASES[$to].'.');
            $this->line('  '.$error->getMessage());
            $this->newLine();
            $this->line('  Check its details in the .env file. The site still uses '.self::DATABASES[$from].'.');

            return self::FAILURE;
        }

        if ($this->call('migrate', ['--database' => $to, '--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }

        if ($this->option('copy')) {
            try {
                $rows = $copier->copy($from, $to);
            } catch (Throwable $error) {
                $this->components->error($error->getMessage());

                return self::FAILURE;
            }

            $this->components->info("Copied {$rows} rows.");
        }

        $env->set('DB_CONNECTION', $to);
        $this->callSilently('config:clear');
        $this->components->info('The site now uses '.self::DATABASES[$to].'. Restart "php artisan serve" if it is running.');

        if (! $this->option('copy') && DB::connection($to)->table('users')->doesntExist()) {
            $this->line('  This database has no admin yet. Add one with: php artisan app:admin');
        }

        return self::SUCCESS;
    }
}
