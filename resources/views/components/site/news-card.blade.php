@props(['item', 'level' => 2])
{{-- News without a web address is shown, but is not a link. --}}
@php($tag = $item->url ? 'a' : 'div')
<{{ $tag }} @if ($item->url) href="{{ route('news.open', $item) }}" target="_blank" rel="noopener" @endif
    {{ $attributes->class(['flex flex-col overflow-hidden rounded-lg bg-white shadow-md', 'transition hover:-translate-y-1 hover:shadow-xl' => $item->url]) }}>
    <img src="{{ image_url($item->picture) }}" alt="" class="h-48 w-full bg-gray-200 object-cover" loading="lazy">
    <div class="flex flex-1 flex-col p-4">
        <p class="mb-1 text-xs text-gray-600">{{ $item->author }} @if ($item->sponsored)<span class="font-semibold text-indigo-700">· Sponsored</span>@endif</p>
        <h{{ $level }} class="mb-3 line-clamp-3 font-semibold text-heading">{{ $item->title }}</h{{ $level }}>
        <p class="mt-auto flex justify-between text-sm text-gray-600">
            <time datetime="{{ $item->date->toDateString() }}">{{ $item->date->format('M d, Y') }}</time>
            <span><i class="fa-solid fa-eye" aria-hidden="true"></i> {{ number_format($item->views) }}<span class="sr-only"> views</span></span>
        </p>
    </div>
</{{ $tag }}>
