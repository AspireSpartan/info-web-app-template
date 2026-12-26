<x-layouts.site title="Blog" overlay>
    <x-site.hero />
    <div id="articles" class="mx-auto max-w-7xl scroll-mt-20 px-4 py-16">
        <div class="mb-12 flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-bold [--rich-color:var(--color-highlight)] sm:text-5xl">{{ rich(content('blog_title')) }}</h2>
                <p class="mt-3 text-gray-700">{{ rich(content('blog_text')) }}</p>
            </div>
            <form action="{{ route('blog.index') }}#articles" role="search" class="flex w-full gap-2 sm:w-auto">
                <input type="search" name="search" value="{{ $search }}" aria-label="Search articles" placeholder="Search articles" class="field sm:w-64">
                <x-ui.button variant="dark">Search</x-ui.button>
            </form>
        </div>
        @if ($posts->isEmpty())
            <x-ui.empty>{{ $search === '' ? 'There are no articles yet. Please come back soon.' : "No article matches “{$search}”." }}</x-ui.empty>
        @else
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($posts as $post)
                    <x-site.post-card :$post />
                @endforeach
            </div>
        @endif
        <div class="mt-10">{{ $posts->fragment('articles')->links() }}</div>
    </div>
</x-layouts.site>
