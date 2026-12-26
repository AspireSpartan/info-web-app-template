@php
    $items = $announcements->map(fn ($item) => [
        'id' => $item->id,
        'category' => $item->category,
        'isNew' => $item->is_new,
        'text' => mb_strtolower("{$item->title} {$item->category} {$item->office} {$item->content}"),
    ]);
    $groups = [
        ['Recent Updates', 'fa-solid fa-bolt text-amber-500', true],
        ['Earlier Announcements', 'fa-solid fa-clock-rotate-left text-gray-500', false],
    ];
@endphp
<section id="announcements" class="scroll-mt-20 bg-white py-16" x-data="announcements({{ Js::from($items) }})">
    <div class="mx-auto max-w-7xl px-4">
        <div class="mb-10 flex items-start gap-4 lg:px-24">
            <i class="fa-solid fa-bullhorn mt-1 text-4xl text-highlight sm:text-5xl" aria-hidden="true"></i>
            <div class="min-w-0">
                <h2 class="text-2xl font-bold [--rich-color:var(--color-highlight)] sm:text-4xl">{{ rich(content('announcements_title')) }}</h2>
                <p class="mt-3 text-gray-700">{{ rich(content('announcements_text')) }}</p>
                <a href="{{ route('services.track') }}" class="mt-2 inline-block font-semibold text-indigo-700 hover:underline">Track a request <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
            </div>
        </div>
        @if ($announcements->isEmpty())
            <x-ui.empty>There are no announcements right now.</x-ui.empty>
        @else
            <div class="mb-10 rounded-xl p-5 shadow-md ring-1 ring-gray-100">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative w-full sm:w-64">
                        <i class="fa-solid fa-magnifying-glass absolute top-1/2 left-3 -translate-y-1/2 text-sm text-gray-500" aria-hidden="true"></i>
                        <input type="search" x-model="search" aria-label="Search announcements" placeholder="Search announcements" class="field pl-9">
                    </div>
                    @foreach (['' => 'All', ...$announcements->pluck('category', 'category')->sort()] as $category => $text)
                        <button type="button" @click="category = {{ Js::from($category) }}" :aria-pressed="category === {{ Js::from($category) }}"
                                :class="category === {{ Js::from($category) }} ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-800 hover:bg-gray-200'"
                                class="rounded-full px-4 py-2 text-sm font-medium">{{ $text }}</button>
                    @endforeach
                </div>
                <p class="mt-4 text-sm text-gray-600" aria-live="polite">Showing <span x-text="count()">{{ $announcements->count() }}</span> of {{ $announcements->count() }} announcements</p>
            </div>
            <div x-cloak x-show="count() === 0"><x-ui.empty>No announcement matches your search.</x-ui.empty></div>
            @foreach ($groups as [$heading, $icon, $isNew])
                @continue($announcements->where('is_new', $isNew)->isEmpty())
                <div x-show="count({{ Js::from($isNew) }}) > 0" class="mb-12 last:mb-0">
                    <h3 class="mb-5 flex items-center gap-2 text-xl font-semibold"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $heading }}
                        <x-ui.badge :tone="$isNew ? 'indigo' : 'gray'" class="ml-auto"><span x-text="count({{ Js::from($isNew) }})"></span> {{ $isNew ? 'new' : 'found' }}</x-ui.badge>
                    </h3>
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($announcements->where('is_new', $isNew) as $item)
                            <article x-show="matches({{ $item->id }})" class="flex min-w-0 flex-col items-start rounded-xl p-5 shadow-md ring-1 ring-gray-100">
                                <x-ui.badge tone="indigo">{{ $item->category }}</x-ui.badge>
                                <h4 class="mt-3 font-semibold wrap-anywhere">{{ $item->title }}</h4>
                                <p class="mt-2 text-sm wrap-anywhere whitespace-pre-line text-gray-600" :class="open === {{ $item->id }} || 'line-clamp-3'">{{ $item->content }}</p>
                                <button type="button" @click="open = open === {{ $item->id }} ? null : {{ $item->id }}" :aria-expanded="open === {{ $item->id }}" class="mt-2 mb-4 text-sm font-semibold text-indigo-700 hover:underline">
                                    <span x-text="open === {{ $item->id }} ? 'Show less' : 'Read more'">Read more</span><span class="sr-only">: {{ $item->title }}</span>
                                </button>
                                <p class="mt-auto flex w-full flex-wrap justify-between gap-2 border-t border-gray-100 pt-3 text-xs text-gray-600">
                                    <span><i class="fa-solid fa-building" aria-hidden="true"></i> {{ $item->office }}</span>
                                    <time datetime="{{ $item->date->toDateString() }}"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $item->date->format('M j, Y') }}</time>
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>
