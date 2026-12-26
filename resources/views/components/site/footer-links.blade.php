@props(['links'])
<ul class="mt-3 space-y-1.5 font-reading text-sm text-stone-300">
    @foreach ($links as $link)
        <li><a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="hover:text-white hover:underline">{{ $link->title }}</a></li>
    @endforeach
</ul>
