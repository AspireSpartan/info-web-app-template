@props(['title'])
<section>
    <h2 class="mb-3 text-xl">{{ $title }}</h2>
    {{ $slot }}
</section>
