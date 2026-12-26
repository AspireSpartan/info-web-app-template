<section id="news" class="scroll-mt-20 bg-gray-100 py-14">
    <div class="mx-auto max-w-7xl px-4">
        @if ($logos->isNotEmpty())
            {{-- The second copy makes the row look endless. --}}
            <div class="mb-16 overflow-hidden" aria-label="Partners" role="group">
                <div class="flex w-max animate-marquee hover:[animation-play-state:paused]">
                    @foreach ([false, true] as $copy)
                        <div class="flex min-w-[min(100vw,80rem)] shrink-0 justify-around gap-12 pr-12" @if ($copy) aria-hidden="true" @endif>
                            @foreach ($logos as $logo)
                                <img src="{{ image_url($logo->image) }}" alt="{{ $logo->name }}" title="{{ $logo->name }}" class="h-20 w-auto max-w-40 object-contain">
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="grid items-center gap-8 lg:grid-cols-[18rem_1fr]">
            <div>
                <x-site.title :text="content('news_title')" class="text-heading [--rich-color:var(--color-highlight)] lg:text-4xl!" />
                <p class="mt-3 mb-6 text-gray-700">{{ rich(content('news_teaser')) }}</p>
                <x-ui.button variant="outline" :href="route('news.index')" class="text-heading">More News</x-ui.button>
            </div>
            @if ($news->isEmpty())
                <x-ui.empty>There is no news yet. Please come back soon.</x-ui.empty>
            @else
                <x-ui.carousel label="Latest news">
                    @foreach ($news as $item)
                        <x-site.news-card :$item :level="3" class="w-[min(18rem,80vw)] shrink-0 snap-start" />
                    @endforeach
                </x-ui.carousel>
            @endif
        </div>
    </div>
</section>
