<?php

namespace App\Console\Commands;

use App\Support\DataTables;
use Database\Seeders\SampleDataSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SampleData extends Command
{
    protected $signature = 'app:sample-data {--remove : Take the sample data out again}';

    protected $description = 'Fill the site with sample content, or remove it';

    public function handle(): int
    {
        // Running it twice never doubles the samples, and your own rows stay.
        $removed = DB::transaction(fn () => array_sum(array_map(
            fn (string $table) => DB::table($table)->where('is_sample', true)->delete(),
            DataTables::SAMPLED,
        )));

        if ($this->option('remove')) {
            $this->components->info("Removed {$removed} sample rows. Your own content was not touched.");

            return self::SUCCESS;
        }

        $this->call('db:seed', ['--class' => SampleDataSeeder::class, '--force' => true]);
        $this->components->info('The sample data is in. Remove it with: php artisan app:sample-data --remove');

        return self::SUCCESS;
    }
}
