@props(['href' => null, 'variant' => 'primary', 'type' => 'submit', 'icon' => null, 'pill' => false])
{{-- A link when it has an href, a button otherwise. --}}
@php
    $classes = 'inline-flex items-center justify-center gap-2 text-sm font-semibold transition-colors disabled:cursor-not-allowed disabled:opacity-50 '.($pill || $variant === 'outline' ? 'rounded-full px-8 py-2 ' : 'rounded-md px-4 py-2 ').match ($variant) {
        'primary' => 'bg-accent text-gray-900 hover:bg-accent-dark',
        'dark' => 'bg-blue-950 text-white hover:bg-blue-900',
        'blue' => 'bg-blue-600 text-white hover:bg-blue-700',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'quiet' => 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
        'outline' => 'border-2 border-current bg-transparent uppercase hover:bg-black/5',
    };
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>@if ($icon)<i class="{{ $icon }}" aria-hidden="true"></i>@endif{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>@if ($icon)<i class="{{ $icon }}" aria-hidden="true"></i>@endif{{ $slot }}</button>
@endif
