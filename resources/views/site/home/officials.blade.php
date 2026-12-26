@if ($officials->isNotEmpty())
    <section id="officials" class="relative scroll-mt-20 overflow-hidden bg-slate-200 py-20">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-10 grid items-center gap-6 lg:grid-cols-2">
                <x-site.title :text="content('officials_title')" class="text-blue-950 [--rich-color:var(--color-highlight)]" />
                <p class="text-lg text-gray-800">{{ rich(content('officials_text')) }}</p>
            </div>
            <x-ui.carousel label="Public officials">
                @foreach ($officials as $official)
                    <article class="relative flex h-[26rem] w-[min(20rem,80vw)] shrink-0 snap-start flex-col items-center justify-end overflow-hidden rounded-xl bg-gray-700 p-6 text-center text-white">
                        <img src="{{ image_url($official->picture, 'images/person.svg') }}" alt="" class="absolute inset-0 size-full object-cover object-top" loading="lazy">
                        <div class="absolute inset-0 bg-linear-to-t from-black via-black/40 via-40% to-transparent"></div>
                        <h3 class="relative text-2xl font-semibold wrap-break-word">{{ $official->position }}</h3>
                        <p class="relative mt-1 text-gray-200">{{ $official->name }}</p>
                        <img src="{{ image_url($official->icon ?? $official->picture, 'images/person.svg') }}" alt="" class="relative mt-3 size-14 rounded-full border-2 border-white/60 bg-gray-300 object-cover object-top" loading="lazy">
                    </article>
                @endforeach
            </x-ui.carousel>
        </div>
    </section>
@endif
