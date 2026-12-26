<x-layouts.site title="About Us" overlay>
    <section class="relative grid min-h-[34rem] place-items-center bg-slate-800 bg-cover bg-center px-4 pt-20 text-center text-white" style="background-image: url('{{ image_url(content('about_background')) }}')">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative">
            <x-site.title :level="1" :text="content('about_title')" />
            <p class="mt-5 font-display text-lg sm:text-2xl">{{ rich(content('about_subtitle')) }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-16 [--rich-color:var(--color-highlight)]">
        <div class="grid gap-10 text-lg text-gray-700 lg:grid-cols-3">
            <h2 class="font-display text-2xl font-bold text-gray-900 sm:text-3xl">{{ rich(content('about_intro_title')) }}</h2>
            <p>{{ rich(content('about_intro_1')) }}</p>
            <p>{{ rich(content('about_intro_2')) }}</p>
        </div>
        @if ($offers->isNotEmpty())
            <hr class="mx-auto my-14 max-w-xl border-2 border-heading">
            <x-site.title :text="content('offers_title')" class="mb-10 text-highlight" />
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($offers as $offer)
                    <article class="flex items-center gap-5 rounded-2xl p-5 shadow-md ring-1 ring-gray-100">
                        <div class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-full bg-gray-300 text-2xl text-white">
                            @if ($offer->image)
                                <img src="{{ image_url($offer->image) }}" alt="" class="size-full object-cover" loading="lazy">
                            @else
                                <i class="{{ $offer->icon }} text-gray-700" aria-hidden="true"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-semibold wrap-break-word">{{ $offer->title }}</h3>
                            <p class="mt-1 text-sm wrap-break-word text-gray-700">{{ $offer->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="bg-blue-950 bg-cover bg-center px-4 py-20 text-white" style="background-image: linear-gradient(rgb(23 37 84 / .55), rgb(23 37 84 / .55)), url('{{ image_url(content('goals_background')) }}')">
        <div class="mx-auto max-w-6xl space-y-14">
            @foreach (['vision', 'mission', 'goal'] as $part)
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:gap-8">
                    <img src="{{ image_url(content("{$part}_icon")) }}" alt="" class="size-14 shrink-0 object-contain">
                    <div class="border-white sm:border-l-8 sm:pl-8">
                        <h2 class="font-display text-3xl font-bold">{{ rich(content("{$part}_title")) }}</h2>
                        <p class="mt-3 max-w-3xl text-lg drop-shadow-md">{{ rich(content("{$part}_text")) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if ($photos->isNotEmpty())
        <section class="px-4 py-16 text-center [--rich-color:var(--color-highlight)]">
            <div class="mx-auto max-w-7xl">
                <x-site.title :text="content('community_title')" />
                <p class="mx-auto mt-4 mb-8 max-w-2xl text-lg text-gray-700">{{ rich(content('community_text')) }}</p>
                <x-ui.carousel label="Community photos" progress>
                    @foreach ($photos as $photo)
                        <figure class="relative w-[min(26rem,80vw)] shrink-0 snap-center overflow-hidden rounded-xl shadow-lg">
                            <img src="{{ image_url($photo->image) }}" alt="{{ $photo->title }}" class="h-64 w-full bg-gray-200 object-cover" loading="lazy">
                            @if ($photo->title)
                                <figcaption class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/80 to-transparent p-4 pt-10 text-left font-semibold text-white">{{ $photo->title }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </x-ui.carousel>
                <p class="mx-auto mt-10 max-w-3xl border-t border-gray-200 pt-6 text-gray-700">{{ rich(content('community_footer')) }}</p>
            </div>
        </section>
    @endif

    @if ($team->isNotEmpty())
        <section class="bg-neutral-900 px-4 py-20 text-center text-white [--rich-color:var(--color-highlight)]">
            <div class="mx-auto max-w-7xl">
                <x-site.title :text="content('team_title')" />
                <p class="mx-auto mt-6 mb-14 max-w-2xl text-gray-200">{{ rich(content('team_text')) }}</p>
                <div class="flex flex-wrap justify-center gap-10">
                    @foreach ($team as $member)
                        <article class="relative flex min-h-[28rem] w-full max-w-xs flex-col justify-end overflow-hidden rounded-xl p-6 text-left shadow-2xl">
                            <img src="{{ image_url($member->image, 'images/person.svg') }}" alt="" class="absolute inset-0 size-full object-cover object-top" loading="lazy">
                            <div class="absolute inset-0 bg-linear-to-t from-black via-black/75 to-transparent"></div>
                            <p class="relative font-display text-lg text-highlight">{{ $member->role }}</p>
                            <h3 class="relative text-xl font-semibold wrap-break-word">{{ $member->name }}</h3>
                            <p class="relative mt-2 text-sm wrap-break-word text-gray-200">{{ $member->description }}</p>
                            <div class="relative mt-4 flex flex-wrap gap-3">
                                @foreach ($member->social_links ?? [] as $link)
                                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }}: {{ App\Support\Icons::SOCIAL[$link['icon']] ?? 'link' }}" class="grid size-9 place-items-center rounded-full bg-white/20 hover:bg-highlight"><i class="{{ $link['icon'] }}" aria-hidden="true"></i></a>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
