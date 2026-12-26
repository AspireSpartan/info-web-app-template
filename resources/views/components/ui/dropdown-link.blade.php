@props(['href'])
<a href="{{ $href }}" @click="open = false" {{ $attributes->class('block px-4 py-2 text-sm text-white hover:bg-gray-700') }}>{{ $slot }}</a>
