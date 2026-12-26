<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\BlogPost;
use App\Models\BusinessPermit;
use App\Models\CedulaApplication;
use App\Models\CommunityPhoto;
use App\Models\Concern;
use App\Models\ContactMessage;
use App\Models\Link;
use App\Models\NewsItem;
use App\Models\Offer;
use App\Models\Official;
use App\Models\PartnerLogo;
use App\Models\Project;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

/**
 * Made-up content, so that a new site does not start empty. Every row is
 * marked as a sample. Use "php artisan app:sample-data" to add or remove it.
 */
class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->content();
        $this->aboutPage();
        $this->links();
        $this->requests();
    }

    private function content(): void
    {
        $this->add(NewsItem::class, [
            ['title' => 'Pagsisimula ng Libreng Bakuna sa mga Barangay', 'author' => 'City Health Office', 'date' => $this->daysAgo(2), 'picture' => $this->picture('health'), 'views' => 184, 'sponsored' => false],
            ['title' => 'Paghahanda sa Tag-ulan: Mga Dapat Tandaan ng Bawat Pamilya', 'author' => 'Disaster Risk Office', 'date' => $this->daysAgo(6), 'picture' => $this->picture('storm'), 'views' => 263, 'sponsored' => false],
            ['title' => 'Pagdiriwang ng Araw ng Kalayaan sa Plaza', 'author' => 'Tourism Office', 'date' => $this->daysAgo(12), 'picture' => $this->picture('festival'), 'views' => 97, 'sponsored' => true],
            ['title' => 'Bagong Pamilihang Bayan, Bukas na sa Publiko', 'author' => 'Public Information Office', 'date' => $this->daysAgo(20), 'picture' => $this->picture('market'), 'views' => 141, 'sponsored' => false],
            ['title' => 'Balik-Eskwela: Tulong para sa mga Mag-aaral', 'author' => 'Education Office', 'date' => $this->daysAgo(31), 'picture' => $this->picture('school'), 'views' => 76, 'sponsored' => false],
        ], fn (array $row) => [...$row, 'url' => 'https://example.com/news']);

        $this->add(BlogPost::class, [
            ['title' => 'Pag-unlad ng Agrikultura sa Ating Lungsod', 'image' => 'farm', 'author' => 'Liza Ramos', 'author_title' => 'Agriculture Officer', 'person' => 4, 'days' => 3, 'content' => "Tinatalakay sa artikulong ito ang mga bagong teknolohiya at programa na nagpapalago sa sektor ng agrikultura.\n\nMula sa mas matibay na binhi hanggang sa mga pagsasanay para sa mga magsasaka, unti-unting nagbubunga ang pagtutulungan ng pamahalaan at ng komunidad."],
            ['title' => 'Kultura at Tradisyon ng mga Pilipino', 'image' => 'festival', 'author' => 'Marco Villanueva', 'author_title' => 'Tourism Officer', 'person' => 1, 'days' => 11, 'content' => "Isang malalim na pagtingin sa mga makukulay na tradisyon at kultura na bumubuo sa ating pagkakakilanlan.\n\nTuwing pista, nagsasama-sama ang buong komunidad upang ipagdiwang ang ating kasaysayan."],
            ['title' => 'Epekto ng Teknolohiya sa Kabataan', 'image' => 'school', 'author' => 'Grace Mendoza', 'author_title' => 'Education Officer', 'person' => 2, 'days' => 19, 'content' => "Pagsusuri kung paano binabago ng makabagong teknolohiya ang pamumuhay at pag-aaral ng mga kabataan.\n\nMahalaga ang gabay ng mga magulang at guro sa tamang paggamit nito."],
            ['title' => 'Pagpapahalaga sa Kalikasan at Kapaligiran', 'image' => 'planting', 'author' => 'Paolo Santiago', 'author_title' => 'Environment Officer', 'person' => 3, 'days' => 28, 'content' => "Mga hakbang at inisyatibo para mapanatili ang kalinisan at kagandahan ng kalikasan.\n\nSa huling tree planting, mahigit dalawang daang punla ang naitanim ng mga boluntaryo."],
        ], fn (array $row) => [
            'title' => $row['title'],
            'content' => $row['content'],
            'image' => $this->picture($row['image']),
            'author' => $row['author'],
            'author_title' => $row['author_title'],
            'author_image' => $this->picture("person-{$row['person']}"),
            'published_at' => $this->daysAgo($row['days']),
        ]);

        $this->add(Project::class, [
            ['title' => 'Highway Development for Rural Connectivity', 'site' => 'Upland Barangays, Phase 3', 'scope' => 'Construction of a modern road with bike lanes and pedestrian sidewalks.', 'outcome' => 'Reduced travel time and better access to markets, schools and clinics.', 'image' => 'highway'],
            ['title' => 'Urban Flood Control and Drainage System', 'site' => 'Downtown Riverside', 'scope' => 'Installation of modern drainage and flood control infrastructure.', 'outcome' => 'Significantly fewer flooding incidents during the rainy season.', 'image' => 'drainage'],
            ['title' => 'Heritage Site Restoration', 'site' => 'Old Town Plaza', 'scope' => 'Restoration and preservation of historical buildings and landmarks.', 'outcome' => 'Revitalized cultural heritage and increased tourism.', 'image' => 'heritage'],
            ['title' => 'Community Park Development', 'site' => 'Central District', 'scope' => 'Creation of sustainable green spaces and recreational facilities.', 'outcome' => 'Enhanced community well-being and environmental quality.', 'image' => 'park'],
            ['title' => 'Renewable Energy Installation', 'site' => 'City Solar Farm', 'scope' => 'Installation of solar panels to provide clean energy.', 'outcome' => 'Reduced carbon footprint and lower electricity costs for public buildings.', 'image' => 'solar'],
        ], fn (array $row, int $index) => [...$row, 'image' => $this->picture($row['image']), 'created_at' => now()->subWeeks($index * 3)]);

        $this->add(Announcement::class, [
            ['title' => 'Cedula Releasing Schedule', 'category' => 'Cedula Request', 'office' => 'Treasurer’s Office', 'date' => $this->daysAgo(1), 'content' => 'Approved cedula applications may be claimed on weekdays from 8:00 AM to 4:00 PM. Please bring a valid ID and your reference number.', 'is_new' => true],
            ['title' => 'Website Maintenance Advisory', 'category' => 'Website Update', 'office' => 'Website Administration', 'date' => $this->daysAgo(3), 'content' => 'Our website will undergo scheduled maintenance this weekend from 10:00 PM to 2:00 AM. Online services may be unavailable for a short time. We apologize for any inconvenience.', 'is_new' => true],
            ['title' => 'Free Medical Mission this Saturday', 'category' => 'Public Advisory', 'office' => 'City Health Office', 'date' => $this->daysAgo(4), 'content' => 'Free check-ups, dental services and medicine will be available at the covered court from 8:00 AM. All residents are welcome.', 'is_new' => true],
            ['title' => 'Business Permit Renewal Period', 'category' => 'Business Permit Request', 'office' => 'Business Permits Office', 'date' => $this->daysAgo(16), 'content' => 'Renewal of business permits is ongoing. Apply online to skip the line, then wait for the approval of your application.', 'is_new' => false],
            ['title' => 'Streetlight Repairs Completed', 'category' => 'Report Concern', 'office' => 'Engineering Department', 'date' => $this->daysAgo(23), 'content' => 'All streetlights that were reported last month have been repaired. Thank you to everyone who used the online form.', 'is_new' => false],
            ['title' => 'Community Clean-up Drive', 'category' => 'Public Advisory', 'office' => 'Environment Office', 'date' => $this->daysAgo(35), 'content' => 'Join your neighbors for the monthly clean-up drive. Gloves and bags will be provided at the barangay hall.', 'is_new' => false],
        ]);

        $this->add(PartnerLogo::class, ['Local Government', 'Health', 'Environment', 'Education', 'Public Safety', 'Public Works'],
            fn (string $name, int $index) => ['name' => $name, 'image' => $this->picture('logo-'.($index + 1))]);

        $this->add(Official::class, [
            ['name' => 'Ramon Dela Vega', 'position' => 'Mayor'],
            ['name' => 'Isabel Navarro', 'position' => 'Vice Mayor'],
            ['name' => 'Antonio Reyes', 'position' => 'Congressman'],
            ['name' => 'Teresa Bautista', 'position' => 'Councilor'],
            ['name' => 'Miguel Soriano', 'position' => 'Councilor'],
            ['name' => 'Carmela Flores', 'position' => 'Board Member'],
        ], fn (array $row, int $index) => [...$row, 'picture' => $this->picture('person-'.($index + 1))]);
    }

    private function aboutPage(): void
    {
        $this->add(Offer::class, [
            ['title' => 'Cedula Request Made Easy', 'description' => 'Apply for your community tax certificate online with just a few clicks.', 'icon' => 'fa-solid fa-id-card'],
            ['title' => 'Business Permits Online', 'description' => 'Send your business permit application from home and download your receipt.', 'icon' => 'fa-solid fa-file-signature'],
            ['title' => 'Real-Time LGU News', 'description' => 'Get updated with the latest ordinances, barangay announcements, and bulletins.', 'icon' => 'fa-solid fa-newspaper'],
            ['title' => 'Public Service Announcements', 'description' => 'Stay informed about important public service announcements and events.', 'icon' => 'fa-solid fa-bullhorn'],
            ['title' => 'Track Your Request', 'description' => 'Use your reference number to see the status of your request at any time.', 'icon' => 'fa-solid fa-magnifying-glass'],
            ['title' => 'Community Feedback Portal', 'description' => 'Report a concern or send us a message to help improve local services.', 'icon' => 'fa-solid fa-comments'],
        ]);

        $this->add(CommunityPhoto::class, [
            ['title' => 'Tree Planting', 'image' => 'planting'],
            ['title' => 'Medical Mission', 'image' => 'health'],
            ['title' => 'Town Meeting', 'image' => 'meeting'],
            ['title' => 'Town Fiesta', 'image' => 'festival'],
            ['title' => 'Back to School', 'image' => 'school'],
        ], fn (array $row) => ['title' => $row['title'], 'image' => $this->picture($row['image'])]);

        $this->add(TeamMember::class, [
            ['name' => 'Alex Rivera', 'role' => 'Lead Developer', 'description' => 'Responsible for system architecture, the backend, and performance.'],
            ['name' => 'Bea Castillo', 'role' => 'Front-end Developer', 'description' => 'Turns ideas into clean, responsive, and engaging pages.'],
            ['name' => 'Chris Aquino', 'role' => 'Designer', 'description' => 'Makes complex services simple, accessible, and pleasant to use.'],
        ], fn (array $row, int $index) => [
            ...$row,
            'image' => $this->picture('person-'.($index + 1)),
            'social_links' => [['icon' => 'fa-brands fa-github', 'url' => 'https://github.com/'], ['icon' => 'fa-solid fa-globe', 'url' => 'https://example.com/']],
        ]);
    }

    private function links(): void
    {
        $this->add(Link::class, [
            ['group' => 'social', 'title' => 'Facebook', 'url' => 'https://www.facebook.com/', 'icon' => 'fa-brands fa-facebook-f'],
            ['group' => 'social', 'title' => 'X (Twitter)', 'url' => 'https://x.com/', 'icon' => 'fa-brands fa-x-twitter'],
            ['group' => 'social', 'title' => 'LinkedIn', 'url' => 'https://www.linkedin.com/', 'icon' => 'fa-brands fa-linkedin-in'],
            ['group' => 'about', 'title' => 'GOV.PH', 'url' => 'https://www.gov.ph/'],
            ['group' => 'about', 'title' => 'Open Data Portal', 'url' => 'https://data.gov.ph/'],
            ['group' => 'about', 'title' => 'Official Gazette', 'url' => 'https://www.officialgazette.gov.ph/'],
            ['group' => 'government', 'title' => 'Office of the President', 'url' => 'https://op-proper.gov.ph/'],
            ['group' => 'government', 'title' => 'Office of the Vice President', 'url' => 'https://www.ovp.gov.ph/'],
            ['group' => 'government', 'title' => 'Senate of the Philippines', 'url' => 'https://senate.gov.ph/'],
            ['group' => 'government', 'title' => 'House of Representatives', 'url' => 'https://www.congress.gov.ph/'],
            ['group' => 'government', 'title' => 'Supreme Court', 'url' => 'https://sc.judiciary.gov.ph/'],
            ['group' => 'government', 'title' => 'Court of Appeals', 'url' => 'https://ca.judiciary.gov.ph/'],
            ['group' => 'government', 'title' => 'Sandiganbayan', 'url' => 'https://sb.judiciary.gov.ph/'],
        ]);
    }

    private function requests(): void
    {
        $barangays = config('site.barangays');
        $barangay = fn (int $index) => $barangays[($index * 7) % count($barangays)];
        $sent = fn (int $index) => ['created_at' => $at = now()->subDays($index * 24 + 1)->subHours($index), 'updated_at' => $at];

        $this->add(CedulaApplication::class, [
            ['first_name' => 'Juan', 'last_name' => 'Dela Cruz', 'profession' => 'Teacher', 'gross_annual_income' => 324000, 'status' => 'pending'],
            ['first_name' => 'Maria', 'last_name' => 'Santos', 'profession' => 'Nurse', 'gross_annual_income' => 456500, 'status' => 'done'],
            ['first_name' => 'Pedro', 'last_name' => 'Reyes', 'profession' => 'Driver', 'gross_annual_income' => 198000, 'status' => 'done'],
        ], fn (array $row, int $index) => [
            ...$row, ...$sent($index),
            'barangay' => $barangay($index + 1),
            'residential_address' => ($index + 12).' Sampaguita Street',
            'date_of_birth' => '19'.(80 + $index * 5).'-06-12',
            'place_of_birth' => config('site.place'),
            'citizenship' => 'Filipino',
            'civil_status' => $index % 2 ? 'married' : 'single',
        ]);

        $this->add(BusinessPermit::class, [
            ['business_name' => 'Aling Nena Sari-Sari Store', 'business_type' => 'sole_proprietorship', 'owner_first_name' => 'Nena', 'owner_last_name' => 'Garcia', 'business_activity' => 'Retail of household goods and snacks.', 'capitalization' => 50000, 'status' => 'pending'],
            ['business_name' => 'Island Brew Coffee', 'business_type' => 'partnership', 'owner_first_name' => 'Joel', 'owner_last_name' => 'Tan', 'business_activity' => 'Coffee shop with dine-in and take-out.', 'capitalization' => 750000, 'status' => 'approved'],
        ], fn (array $row, int $index) => [
            ...$row, ...$sent($index),
            'business_barangay' => $barangay($index + 4),
            'business_address' => ($index + 5).' Market Road',
            'business_email' => 'business@example.com',
            'owner_address' => ($index + 21).' Rosal Street',
            'owner_phone' => '0900 000 000'.$index,
            'owner_email' => 'owner@example.com',
        ]);

        $this->add(Concern::class, [
            ['reporter_name' => 'Anna Lim', 'concern_description' => 'The streetlight in front of the chapel has been out for three nights.', 'status' => 'in_progress', 'priority' => 'priority'],
            ['reporter_name' => 'Jose Mercado', 'concern_description' => 'A clogged drain floods the corner whenever it rains.', 'status' => 'pending', 'priority' => 'urgent'],
            ['reporter_name' => 'Elena Cruz', 'concern_description' => 'Garbage was not collected last week.', 'status' => 'resolved', 'priority' => 'normal'],
        ], fn (array $row, int $index) => [
            ...$row, ...$sent($index),
            'reporter_email' => 'resident@example.com',
            'concern_date' => $this->daysAgo($index * 24 + 2),
            'concern_time' => '18:30',
            'concern_barangay' => $barangay($index + 6),
            'concern_place' => 'Corner of Rizal and Mabini Streets',
        ]);

        $this->add(ContactMessage::class, [
            ['name' => 'Sofia Aguilar', 'email' => 'sofia@example.com', 'subject' => 'Office hours', 'message' => 'Hello! Are your offices open during the lunch break? Thank you.'],
            ['name' => 'Daniel Ong', 'email' => 'daniel@example.com', 'subject' => 'Thank you', 'message' => 'The new park is wonderful. My children love it.', 'read_at' => now()],
        ]);
    }

    /**
     * @param  class-string<Model>  $model
     * @param  callable(mixed, int): array<string, mixed>|null  $complete
     */
    private function add(string $model, array $rows, ?callable $complete = null): void
    {
        foreach ($rows as $index => $row) {
            $model::forceCreate([...($complete ? $complete($row, $index) : $row), 'is_sample' => true]);
        }
    }

    private function daysAgo(int $days): string
    {
        return today()->subDays($days)->toDateString();
    }

    private function picture(string $name): string
    {
        return "images/samples/{$name}.svg";
    }
}
