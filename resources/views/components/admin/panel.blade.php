@props(['title' => null])
<section {{ $attributes->class('min-w-0 rounded-xl bg-white p-5 shadow-md sm:p-6') }}>
    @if ($title)
        <h2 class="mb-5 text-lg font-semibold text-gray-700">{{ $title }}</h2>
    @endif
    {{ $slot }}
</section>
