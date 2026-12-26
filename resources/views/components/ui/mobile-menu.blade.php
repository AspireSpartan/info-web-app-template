@props(['items'])
{{-- The full-screen phone menu. The header that uses it has "menuOpen". --}}
<div x-cloak x-show="menuOpen" x-transition.opacity x-trap.noscroll="menuOpen" @keydown.escape.window="menuOpen = false" role="dialog" aria-modal="true" aria-label="Menu"
     class="fixed inset-0 z-50 flex h-dvh flex-col overflow-y-auto bg-black/95 p-6 text-white lg:hidden">
    <button type="button" @click="menuOpen = false" aria-label="Close menu" class="grid size-11 shrink-0 place-items-center self-end text-2xl"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    <nav class="m-auto w-full max-w-sm space-y-5 pb-10 text-center font-menu text-xl">
        @foreach ($items as $text => $target)
            @if (is_array($target))
                <div x-data="{ open: false }">
                    <button type="button" @click="open = ! open" :aria-expanded="open" class="inline-flex items-center gap-2 hover:text-accent">
                        {{ $text }} <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="open && 'rotate-180'" aria-hidden="true"></i>
                    </button>
                    <div x-cloak x-show="open" x-collapse>
                        @foreach ($target as $child => $url)
                            <a href="{{ $url }}" @click="menuOpen = false" class="block py-2 text-base text-gray-200 first:mt-2 hover:text-accent">{{ $child }}</a>
                        @endforeach
                    </div>
                </div>
            @else
                <a href="{{ $target }}" @click="menuOpen = false" class="block hover:text-accent">{{ $text }}</a>
            @endif
        @endforeach
        {{ $slot }}
    </nav>
</div>
