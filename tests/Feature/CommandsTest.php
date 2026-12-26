<?php

namespace Tests\Feature;

use App\Models\NewsItem;
use App\Models\User;
use App\Support\DatabaseCopier;
use App\Support\DataTables;
use Database\Seeders\SampleDataSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class CommandsTest extends TestCase
{
    public function test_sample_data_never_doubles_and_leaves_your_rows(): void
    {
        $mine = NewsItem::create(['title' => 'Mine', 'author' => 'Me', 'date' => '2026-01-01']);

        $this->artisan('app:sample-data')->assertSuccessful();
        $count = NewsItem::count();
        $this->artisan('app:sample-data')->assertSuccessful();
        $this->assertSame($count, NewsItem::count());

        $this->artisan('app:sample-data --remove')->assertSuccessful();
        $this->assertSame([$mine->id], NewsItem::pluck('id')->all());

        foreach (DataTables::SAMPLED as $table) {
            $this->assertFalse(DB::table($table)->where('is_sample', true)->exists());
        }
    }

    public function test_an_admin_is_added_and_updated(): void
    {
        $this->artisan('app:admin --email=a@example.com --name=Ann --password=short')->assertFailed();
        $this->artisan('app:admin --email=a@example.com --name=Ann --password=longenough1')->assertSuccessful();
        $this->artisan('app:admin --email=a@example.com --password=longenough2')->assertSuccessful();

        $this->assertSame('Ann', User::sole()->name);
        $this->assertTrue(Hash::check('longenough2', User::sole()->password));
    }

    public function test_a_database_that_does_not_answer_changes_nothing(): void
    {
        // A copy, so that a mistake here can never change the real .env file.
        $folder = sys_get_temp_dir().'/'.uniqid('env');
        mkdir($folder);
        file_put_contents("$folder/.env", 'DB_CONNECTION=sqlite');
        $this->app->useEnvironmentPath($folder);
        config(['database.connections.supabase.host' => '127.0.0.1', 'database.connections.supabase.port' => 1]);

        $this->artisan('app:use-database supabase')->expectsOutputToContain('Could not switch')->assertFailed();
        $this->artisan('app:use-database oracle')->assertFailed();

        $this->assertSame('DB_CONNECTION=sqlite', file_get_contents("$folder/.env"));
    }

    public function test_all_data_is_copied_with_its_ids(): void
    {
        $this->seed(SampleDataSeeder::class);
        User::factory()->create();
        $from = config('database.default');
        config(['database.connections.copy' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true]]);
        Artisan::call('migrate', ['--database' => 'copy', '--force' => true]);

        app(DatabaseCopier::class)->copy($from, 'copy');

        foreach (DataTables::ALL as $table) {
            $this->assertEquals(
                DB::connection($from)->table($table)->orderBy('id')->pluck('id'),
                DB::connection('copy')->table($table)->orderBy('id')->pluck('id'),
                $table,
            );
        }

        // A second copy would mix two sites up.
        $this->expectException(RuntimeException::class);
        app(DatabaseCopier::class)->copy($from, 'copy');
    }
}
