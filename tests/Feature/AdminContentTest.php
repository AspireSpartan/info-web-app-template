<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Link;
use App\Models\NewsItem;
use App\Models\Official;
use App\Models\PageContent;
use App\Models\TeamMember;
use Database\Seeders\SampleDataSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    private const NEWS = ['title' => 'Title', 'author' => 'Author', 'date' => '2026-01-01'];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
        $this->signIn();
    }

    public function test_every_admin_screen_opens(): void
    {
        foreach ([false, true] as $filled) {
            if ($filled) {
                $this->seed(SampleDataSeeder::class);
            }

            foreach (['news', 'blog', 'projects', 'announcements', 'officials', 'offers', 'community-photos', 'partner-logos', 'team', 'links'] as $resource) {
                $this->get("/admin/$resource")->assertOk();
                $this->get("/admin/$resource?search=zzz&sort=nothing")->assertOk();
                $this->get("/admin/$resource/create")->assertOk();
            }

            foreach (array_keys(config('content')) as $page) {
                $this->get("/admin/content/$page")->assertOk();
            }

            foreach (['', '?period=day', '?period=year&month=2026-02', '?period=x&month=9999-99', '/messages', '/requests/cedula', '/requests/business-permit'] as $path) {
                $this->get("/admin$path")->assertOk();
            }
        }

        $this->get('/admin/content/nothing')->assertNotFound();
        $this->get('/admin/news/12345')->assertMethodNotAllowed();
        $this->get('/admin/news/12345/edit')->assertNotFound();
    }

    public function test_a_picture_is_stored_replaced_and_deleted(): void
    {
        $this->post('/admin/news', [...self::NEWS, 'picture' => $this->picture()])->assertSessionHasNoErrors();
        $news = NewsItem::sole();
        $first = $this->fileOf($news->picture);
        Storage::disk('uploads')->assertExists($first);

        $this->put("/admin/news/{$news->id}", [...self::NEWS, 'picture' => $this->picture()]);
        $second = $this->fileOf($news->fresh()->picture);
        Storage::disk('uploads')->assertMissing($first)->assertExists($second);

        $this->delete("/admin/news/{$news->id}");
        Storage::disk('uploads')->assertMissing($second);
    }

    public function test_only_real_pictures_can_be_uploaded(): void
    {
        $files = [
            $this->upload('shell.php', '<?php echo 1;'),
            $this->upload('shell.png', '<?php echo 1;'),
            $this->upload('drawing.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script/></svg>'),
            UploadedFile::fake()->create('large.png', 6000, 'image/png'),
        ];

        foreach ($files as $file) {
            $this->post('/admin/news', [...self::NEWS, 'picture' => $file])->assertSessionHasErrors('picture');
        }

        // The name that was sent does not decide the kind of file.
        $this->post('/admin/news', [...self::NEWS, 'picture' => $this->picture('photo.php')]);
        $this->assertSame(0, NewsItem::where('picture', 'like', '%.php')->count());
        $this->assertStringEndsNotWith('.php', implode(' ', Storage::disk('uploads')->allFiles()));
    }

    public function test_pictures_that_came_with_the_app_are_never_deleted(): void
    {
        $official = Official::create(['name' => 'A', 'position' => 'B', 'picture' => 'images/person.svg']);

        $this->delete("/admin/officials/{$official->id}");

        $this->assertModelMissing($official);
        $this->assertFileExists(public_path('images/person.svg'));
    }

    public function test_dangerous_links_are_refused(): void
    {
        $this->post('/admin/news', [...self::NEWS, 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
        $this->post('/admin/links', ['group' => 'about', 'title' => 'A', 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
        $this->post('/admin/team', ['name' => 'A', 'role' => 'B', 'description' => 'C', 'social_links' => [['icon' => 'fa-brands fa-github', 'url' => 'data:x']]])
            ->assertSessionHasErrors('social_links.0.url');
    }

    public function test_unticking_sponsored_is_saved(): void
    {
        $this->post('/admin/news', [...self::NEWS, 'sponsored' => '1']);
        $news = NewsItem::sole();
        $this->assertTrue($news->sponsored);

        $this->put("/admin/news/{$news->id}", [...self::NEWS, 'sponsored' => '0']);
        $this->assertFalse($news->fresh()->sponsored);
    }

    public function test_search_ignores_upper_and_lower_case(): void
    {
        NewsItem::create([...self::NEWS, 'title' => 'Bagong Pamilihan']);

        $this->get('/admin/news?search=PAMILIHAN')->assertSee('Bagong Pamilihan');
        $this->get('/admin/news?search=nothing')->assertDontSee('Bagong Pamilihan');
        $this->get('/admin/news?sponsored=1')->assertDontSee('Bagong Pamilihan');
    }

    public function test_only_the_ticked_rows_are_deleted(): void
    {
        [$one, $two, $three] = array_map(fn ($title) => NewsItem::create([...self::NEWS, 'title' => $title]), ['1', '2', '3']);

        $this->delete('/admin/news', ['ids' => [$one->id, $three->id]])->assertSessionHasNoErrors();
        $this->assertSame([$two->id], NewsItem::pluck('id')->all());

        $this->delete('/admin/news')->assertSessionHasErrors('ids');
    }

    public function test_rows_move_inside_their_own_group(): void
    {
        $add = fn (string $group, string $title) => Link::create(['group' => $group, 'title' => $title, 'url' => 'https://example.com']);
        [$a, $other, $b] = [$add('about', 'A'), $add('government', 'X'), $add('about', 'B')];

        $this->post("/admin/links/{$b->id}/move", ['direction' => 'up']);
        $this->assertSame(['B', 'A'], Link::where('group', 'about')->ordered()->pluck('title')->all());

        // The first row cannot go higher, and other groups do not change.
        $this->post("/admin/links/{$b->id}/move", ['direction' => 'up']);
        $this->assertSame(['B', 'A'], Link::where('group', 'about')->ordered()->pluck('title')->all());
        $this->assertSame(1, $other->fresh()->sort_order);

        $this->post("/admin/links/{$a->id}/move", ['direction' => 'sideways'])->assertSessionHasErrors('direction');
    }

    public function test_all_social_links_of_a_member_can_be_removed(): void
    {
        $member = TeamMember::create(['name' => 'A', 'role' => 'B', 'description' => 'C', 'social_links' => [['icon' => 'fa-brands fa-github', 'url' => 'https://github.com']]]);

        $this->put("/admin/team/{$member->id}", ['name' => 'A', 'role' => 'B', 'description' => 'C']);

        $this->assertSame([], $member->fresh()->social_links);
    }

    public function test_page_texts_and_pictures_can_be_changed_and_put_back(): void
    {
        $this->put('/admin/content/home', ['home_title' => 'Hello *there*', 'home_background' => $this->picture(), 'not_a_field' => 'x'])->assertSessionHasNoErrors();
        $picture = PageContent::firstWhere('key', 'home_background')->value;
        $this->get('/')->assertSee('Hello <span class="rich-highlight">there</span>', false)->assertSee($picture);
        $this->assertSame(2, PageContent::count());

        $this->put('/admin/content/home', ['home_title' => config('content.home.groups.Banner.home_title.default'), 'remove_home_background' => '1']);
        $this->assertSame(0, PageContent::count());
        Storage::disk('uploads')->assertMissing($this->fileOf($picture));
    }

    public function test_a_text_can_be_left_empty(): void
    {
        $this->put('/admin/content/home', ['home_motto' => '']);

        $this->assertSame('', content('home_motto'));
        $this->get('/')->assertOk()->assertDontSee('BREAKING BOUNDARIES');
    }

    public function test_messages_are_read_marked_and_deleted(): void
    {
        $message = ContactMessage::create(['name' => 'Ann', 'email' => 'ann@example.com', 'subject' => 'Hi', 'message' => 'Text']);

        $this->get('/admin')->assertSee('1 unread');
        $this->get("/admin/messages/{$message->id}")->assertOk()->assertSee('Text');
        $this->get('/admin')->assertSee('0 unread');

        $this->put("/admin/messages/{$message->id}", ['read' => '0']);
        $this->get('/admin/messages?unread=1')->assertSee('Ann');

        $this->delete("/admin/messages/{$message->id}");
        $this->assertModelMissing($message);
    }

    private function fileOf(string $path): string
    {
        return substr($path, strlen('uploads/'));
    }
}
