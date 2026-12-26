<x-layouts.site title="News" overlay>
    <div class="bg-slate-800 bg-cover bg-fixed bg-center px-4 pt-28 pb-20" style="background-image: linear-gradient(rgb(31 41 55 / .6), rgb(31 41 55 / .6)), url('{{ image_url(content('news_background')) }}')">
        <div class="mx-auto max-w-7xl rounded-xl bg-white p-6 shadow-xl sm:p-10">
            <div class="mb-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-site.title :level="1" :text="content('news_title')" class="text-heading [--rich-color:var(--color-highlight)]" />
                <p class="max-w-xl font-reading text-gray-700 lg:text-right">{{ rich(content('news_text')) }}</p>
            </div>
            @if ($news->isEmpty())
                <x-ui.empty>There is no news yet. Please come back soon.</x-ui.empty>
            @else
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($news as $item)
                        <x-site.news-card :$item />
                    @endforeach
                </div>
            @endif
            <div class="mt-10">{{ $news->links() }}</div>
        </div>
    </div>
</x-layouts.site>
