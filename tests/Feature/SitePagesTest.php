<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\NewsItem;
use Database\Seeders\SampleDataSeeder;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    /** @return array<string, array{string}> */
    public static function pages(): array
    {
        $paths = [
            '/', '/about-us', '/news', '/blog', '/projects', '/contact-us', '/track',
            '/services/cedula', '/services/business-permit', '/services/report-concern', '/sign-in', '/forgot-password',
        ];

        return array_combine($paths, array_map(fn (string $path) => [$path], $paths));
    }

    #[DataProvider('pages')]
    public function test_every_page_opens_on_an_empty_database(string $path): void
    {
        $this->get($path)->assertOk();
    }

    #[DataProvider('pages')]
    public function test_every_page_opens_with_the_sample_data(string $path): void
    {
        $this->seed(SampleDataSeeder::class);

        $this->get($path)->assertOk();
    }

    public function test_old_addresses_go_to_the_new_ones(): void
    {
        $this->get('/home')->assertRedirect('/');
        $this->get('/morenews')->assertRedirect('/news');
        $this->get('/businesspermit')->assertRedirect('/services/business-permit');
    }

    public function test_a_news_view_counts_once_per_visitor(): void
    {
        $news = NewsItem::create(['title' => 'A', 'author' => 'B', 'date' => '2026-01-01', 'url' => 'https://example.com/a']);

        $this->get("/news/{$news->id}")->assertRedirect('https://example.com/a');
        $this->get("/news/{$news->id}");

        $this->assertSame(1, $news->fresh()->views);
    }

    public function test_articles_with_a_later_date_stay_hidden(): void
    {
        $post = BlogPost::create(['title' => 'Later', 'content' => 'x', 'author' => 'y', 'published_at' => today()->addDay()]);

        $this->get('/blog')->assertDontSee('Later');
        $this->get("/blog/{$post->id}")->assertNotFound();

        $this->travel(1)->days();
        $this->get("/blog/{$post->id}")->assertOk();
    }

    public function test_typed_tags_are_shown_as_text(): void
    {
        $post = BlogPost::create(['title' => '<script>x</script>', 'content' => '*<img src=x onerror=y>*', 'author' => 'y', 'published_at' => today()]);

        $this->get("/blog/{$post->id}")
            ->assertDontSee('<script>x</script>', false)
            ->assertDontSee('<img src=x', false)
            ->assertSee('<span class="rich-highlight">&lt;img src=x onerror=y&gt;</span>', false);
    }

    public function test_odd_ids_are_not_found_and_not_errors(): void
    {
        $this->get('/blog/abc')->assertNotFound();
        $this->get('/projects/99999999999999999999')->assertNotFound();
        $this->get('/services/nothing')->assertNotFound();
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Content-Security-Policy');
    }
}
