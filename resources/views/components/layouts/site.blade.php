@props(['title' => null, 'overlay' => false])
{{-- overlay: the page starts with a picture that goes behind the menu --}}
<x-layouts.base :title="$title" body-class="flex min-h-screen flex-col bg-white">
    <a href="#content" class="sr-only z-60 rounded-md bg-white px-4 py-2 focus:not-sr-only focus:fixed focus:top-2 focus:left-2">Skip to content</a>
    <x-site.header :overlay="$overlay" />
    <main id="content" class="flex-1">{{ $slot }}</main>
    <x-site.footer />
</x-layouts.base>
