<x-layouts.site :title="$post->title">
    <article class="mx-auto max-w-3xl px-4 pt-28 pb-16">
        <a href="{{ route('blog.index') }}#articles" class="text-sm font-semibold text-indigo-700 hover:underline"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> All articles</a>
        <h1 class="mt-6 font-display text-3xl leading-tight font-bold wrap-break-word sm:text-4xl">{{ $post->title }}</h1>
        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <x-site.byline :$post />
            <time datetime="{{ $post->published_at->toDateString() }}" class="text-sm text-gray-600">{{ $post->published_at->format('F d, Y') }}</time>
        </div>
        @if ($post->image)
            <img src="{{ image_url($post->image) }}" alt="" class="mt-8 max-h-[28rem] w-full rounded-xl bg-gray-200 object-cover">
        @endif
        <div class="mt-8 font-reading text-lg leading-relaxed wrap-break-word text-gray-800 [--rich-color:var(--color-highlight)]">{{ rich($post->content) }}</div>
    </article>
    @if ($more->isNotEmpty())
        <section class="bg-gray-100 px-4 py-14">
            <div class="mx-auto max-w-7xl">
                <p class="mb-6 text-2xl font-bold">More articles</p>
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($more as $post)
                        <x-site.post-card :$post />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
