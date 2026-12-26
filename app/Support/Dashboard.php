<?php

namespace App\Support;

use App\Enums\RequestType;
use App\Models\Announcement;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\NewsItem;
use App\Models\Project;
use App\Models\ServiceRequest;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Every figure on the admin dashboard, worked out from the database. */
class Dashboard
{
    public const PERIODS = ['day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'year' => 'Year'];

    public readonly string $period;

    public readonly CarbonImmutable $month;

    public function __construct(string $period = '', string $month = '')
    {
        $this->period = array_key_exists($period, self::PERIODS) ? $period : 'month';
        $this->month = preg_match('/^(19|20)\d\d-(0[1-9]|1[0-2])$/', $month)
            ? CarbonImmutable::createFromFormat('!Y-m', $month, config('app.timezone'))
            : CarbonImmutable::today()->startOfMonth();
    }

    public function start(): CarbonImmutable
    {
        return CarbonImmutable::now()->startOf($this->period);
    }

    /** @return list<array{label: string, value: int, note: string, url: string}> */
    public function cards(): array
    {
        $requests = $this->countRequests($this->start());
        $before = $this->countRequests($this->start()->sub(1, $this->period), $this->start());
        $previous = $this->period === 'day' ? 'yesterday' : "last {$this->period}";

        return [
            [
                'label' => 'New service requests',
                'value' => $requests,
                'note' => sprintf('%+d compared with %s', $requests - $before, $previous),
                'url' => route('admin.requests.index', RequestType::Concern),
            ],
            [
                'label' => 'Requests still open',
                'value' => $this->sumRequests(fn (string $model) => $model::open()->count()),
                'note' => 'All requests, whatever their date',
                'url' => route('admin.requests.index', [RequestType::Concern, 'status' => 'pending']),
            ],
            [
                'label' => 'Completed projects',
                'value' => Project::count(),
                'note' => Project::where('created_at', '>=', $this->start())->count()." added this {$this->period}",
                'url' => route('admin.projects.index'),
            ],
            [
                'label' => 'Unread messages',
                'value' => ContactMessage::unread()->count(),
                'note' => ContactMessage::where('created_at', '>=', $this->start())->count()." received this {$this->period}",
                'url' => route('admin.messages.index'),
            ],
        ];
    }

    /** Requests received in each of the last six months. @return array<string, int> */
    public function requestsByMonth(): array
    {
        $first = CarbonImmutable::now()->startOfMonth()->subMonths(5);

        // Grouped here and not in SQL, because each database names months differently.
        $counts = collect(RequestType::cases())
            ->flatMap(fn (RequestType $type) => $type->model()::where('created_at', '>=', $first)->pluck('created_at'))
            ->countBy(fn ($date) => $date->format('Y-m'));

        return collect(range(0, 5))
            ->map(fn (int $offset) => $first->addMonths($offset))
            ->mapWithKeys(fn (CarbonImmutable $month) => [$month->format('M Y') => $counts->get($month->format('Y-m'), 0)])
            ->all();
    }

    /** The share of all requests that has been dealt with, or null without requests. */
    public function handledPercentage(): ?int
    {
        $all = $this->countRequests();

        if ($all === 0) {
            return null;
        }

        $open = $this->sumRequests(fn (string $model) => $model::open()->count());

        return (int) floor(($all - $open) / $all * 100);
    }

    /** @return Collection<int, NewsItem> */
    public function mostViewedNews(): Collection
    {
        return NewsItem::where('views', '>', 0)->orderByDesc('views')->limit(5)->get();
    }

    /** What was dated in the shown month: day number => titles. @return array<int, list<string>> */
    public function calendar(): array
    {
        $sources = [[Announcement::class, 'date'], [NewsItem::class, 'date'], [BlogPost::class, 'published_at']];
        $days = [];

        foreach ($sources as [$model, $column]) {
            $rows = $model::whereDate($column, '>=', $this->month)
                ->whereDate($column, '<', $this->month->addMonth())
                ->get(['title', $column]);

            foreach ($rows as $row) {
                $days[$row->$column->day][] = $row->title;
            }
        }

        return $days;
    }

    /** @return Collection<int, ServiceRequest> */
    public function latest(RequestType $type): Collection
    {
        return $type->model()::latest()->latest('id')->limit(5)->get();
    }

    private function countRequests(?CarbonImmutable $from = null, ?CarbonImmutable $until = null): int
    {
        return $this->sumRequests(fn (string $model) => $model::query()
            ->when($from, fn ($query) => $query->where('created_at', '>=', $from))
            ->when($until, fn ($query) => $query->where('created_at', '<', $until))
            ->count());
    }

    /** @param  callable(class-string<ServiceRequest>): int  $count */
    private function sumRequests(callable $count): int
    {
        return array_sum(array_map(fn (RequestType $type) => $count($type->model()), RequestType::cases()));
    }
}
