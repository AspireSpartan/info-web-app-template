@props(['post'])
<article class="flex flex-col overflow-hidden rounded-lg bg-white shadow-lg">
    <img src="{{ image_url($post->image) }}" alt="" class="h-48 w-full bg-gray-200 object-cover" loading="lazy">
    <div class="flex flex-1 flex-col p-6">
        <time datetime="{{ $post->published_at->toDateString() }}" class="text-xs text-gray-600">{{ $post->published_at->format('F d, Y') }}</time>
        <h2 class="mt-2 line-clamp-2 text-lg font-semibold wrap-break-word">{{ $post->title }}</h2>
        <p class="mt-2 mb-4 line-clamp-3 text-sm wrap-break-word text-gray-600">{{ App\Support\RichText::plain($post->content) }}</p>
        <x-site.byline :$post class="mt-auto border-b border-gray-100 pb-4" />
        <x-ui.button :href="route('blog.show', $post)" class="mt-4 bg-indigo-600! text-white! hover:bg-indigo-700!">Read More<span class="sr-only">: {{ $post->title }}</span></x-ui.button>
    </div>
</article>
