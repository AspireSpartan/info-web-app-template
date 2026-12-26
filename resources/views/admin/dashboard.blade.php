@php
    $chart = $dashboard->requestsByMonth();
    $highest = max(1, ...array_values($chart));
    $days = $dashboard->calendar();
    $handled = $dashboard->handledPercentage();
@endphp
<x-layouts.admin title="LGU Dashboard">
    <x-slot:actions>
        <nav class="flex rounded-lg bg-white p-1 text-sm shadow-sm" aria-label="Period">
            @foreach (App\Support\Dashboard::PERIODS as $period => $name)
                <a href="{{ request()->fullUrlWithQuery(['period' => $period]) }}" @if ($dashboard->period === $period) aria-current="true" @endif
                   @class(['rounded-md px-4 py-1.5', 'bg-panel text-white' => $dashboard->period === $period, 'hover:bg-gray-100' => $dashboard->period !== $period])>{{ $name }}</a>
            @endforeach
        </nav>
    </x-slot:actions>

    <div class="mb-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($dashboard->cards() as $card)
            <a href="{{ $card['url'] }}" class="rounded-xl bg-white p-6 shadow-md transition first:bg-panel first:text-white hover:-translate-y-0.5">
                <span class="block">{{ $card['label'] }}</span>
                <span class="my-3 block text-4xl font-bold">{{ number_format($card['value']) }}</span>
                <span class="block text-sm opacity-80">{{ $card['note'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="mb-6 grid items-start gap-6 lg:grid-cols-2">
        <div class="grid gap-6">
            <x-admin.panel title="Service requests by month">
                <ol class="flex h-56 items-end gap-3 rounded-lg bg-gray-100 p-4 sm:gap-6">
                    @foreach ($chart as $month => $count)
                        <li class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-1 text-xs">
                            <span class="font-semibold">{{ $count }}</span>
                            <span class="w-full max-w-10 rounded-t-sm bg-amber-500" style="height: {{ round($count / $highest * 72) }}%" aria-hidden="true"></span>
                            <span class="truncate">{{ substr($month, 0, 3) }}<span class="sr-only">{{ substr($month, 3) }}</span></span>
                        </li>
                    @endforeach
                </ol>
            </x-admin.panel>
            <x-admin.panel title="Most viewed news">
                <ol class="space-y-3 text-sm">
                    @forelse ($dashboard->mostViewedNews() as $item)
                        <li class="flex justify-between gap-4"><span class="min-w-0 truncate">{{ $item->title }}</span><span class="shrink-0 font-semibold">{{ number_format($item->views) }}</span></li>
                    @empty
                        <li class="text-gray-600">No news has been opened yet.</li>
                    @endforelse
                </ol>
            </x-admin.panel>
        </div>
        <x-admin.panel id="calendar">
            <div class="mb-4 flex items-center justify-between">
                @foreach ([['left', $dashboard->month->subMonth(), 'Previous month'], null, ['right', $dashboard->month->addMonth(), 'Next month']] as $step)
                    @if ($step)
                        <a href="{{ request()->fullUrlWithQuery(['month' => $step[1]->format('Y-m')]) }}#calendar" aria-label="{{ $step[2] }}" class="grid size-10 place-items-center rounded-md hover:bg-gray-100"><i class="fa-solid fa-chevron-{{ $step[0] }}" aria-hidden="true"></i></a>
                    @else
                        <h2 class="text-lg font-semibold text-gray-700">{{ $dashboard->month->format('F Y') }}</h2>
                    @endif
                @endforeach
            </div>
            <ol class="grid grid-cols-7 gap-1 text-center text-sm">
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $weekday)
                    <li class="py-1 text-xs font-semibold" aria-hidden="true">{{ $weekday }}</li>
                @endforeach
                @for ($day = 1; $day <= $dashboard->month->daysInMonth; $day++)
                    <li @if ($day === 1) style="grid-column-start: {{ $dashboard->month->dayOfWeekIso }}" @endif title="{{ implode("\n", $days[$day] ?? []) }}"
                        @class(['rounded-md py-2', 'bg-amber-100 font-semibold text-amber-900' => isset($days[$day]), 'ring-2 ring-blue-500' => $dashboard->month->setDay($day)->isToday()])>{{ $day }}</li>
                @endfor
            </ol>
            @if ($days)
                <ul class="mt-4 max-h-40 space-y-1 overflow-y-auto border-t border-gray-100 pt-4 text-sm">
                    @foreach (collect($days)->sortKeys() as $day => $titles)
                        @foreach ($titles as $title)<li class="truncate"><strong>{{ $day }}</strong> {{ $title }}</li>@endforeach
                    @endforeach
                </ul>
            @endif
            <div class="mt-6 flex items-center justify-between gap-4 rounded-lg bg-gray-100 p-5">
                <div><p class="font-medium">Requests handled</p><p class="text-sm text-gray-600">{{ $handled === null ? 'No requests yet' : 'Approved, done, resolved or rejected' }}</p></div>
                <div class="grid size-20 shrink-0 place-items-center rounded-full" style="background: conic-gradient(var(--color-amber-500) {{ $handled ?? 0 }}%, #d1d5db 0)">
                    <span class="grid size-14 place-items-center rounded-full bg-gray-100 text-sm font-bold">{{ $handled ?? 0 }}%</span>
                </div>
            </div>
        </x-admin.panel>
    </div>

    @foreach (App\Enums\RequestType::cases() as $type)
        <x-admin.panel class="mb-6">
            <div class="mb-4 flex items-center justify-between gap-4"><h2 class="text-lg font-semibold text-gray-700">Latest: {{ strtolower($type->plural()) }}</h2><a href="{{ route('admin.requests.index', $type) }}" class="shrink-0 text-sm font-semibold text-blue-700 hover:underline">See all</a></div>
            @if (($records = $dashboard->latest($type))->isEmpty())
                <p class="text-sm text-gray-600">Nobody has sent one yet.</p>
            @else
                <x-admin.request-table :$records />
            @endif
        </x-admin.panel>
    @endforeach
</x-layouts.admin>
