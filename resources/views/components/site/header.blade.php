@props(['overlay' => false])
@php($items = App\Support\SiteMenu::items())
<div x-data="siteHeader" @scroll.window.passive="onScroll()">
    <header class="fixed inset-x-0 top-0 z-40 text-white transition duration-300"
            :class="[{{ $overlay ? "scrolled ? 'bg-black/70' : 'bg-black/20'" : "'bg-black/70'" }}, hidden && ! menuOpen && '-translate-y-full']">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4">
            <a href="{{ route('home') }}" class="shrink-0"><img src="{{ image_url(config('site.logo')) }}" alt="{{ config('site.name') }}, home page" class="h-10"></a>
            <nav class="hidden items-center gap-10 font-menu text-[0.95rem] lg:flex">
                @foreach ($items as $text => $target)
                    @if (is_array($target))
                        <x-ui.dropdown :label="$text">
                            @foreach ($target as $child => $url)
                                <x-ui.dropdown-link :href="$url">{{ $child }}</x-ui.dropdown-link>
                            @endforeach
                        </x-ui.dropdown>
                    @else
                        <a href="{{ $target }}" class="hover:text-accent">{{ $text }}</a>
                    @endif
                @endforeach
            </nav>
            <div class="hidden lg:block"><x-ui.button pill :href="route(auth()->check() ? 'admin.dashboard' : 'login')">{{ auth()->check() ? 'Admin' : 'Sign In' }}</x-ui.button></div>
            <button type="button" @click="menuOpen = true" aria-label="Open menu" class="grid size-11 place-items-center text-2xl lg:hidden"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
        </div>
    </header>
    <x-ui.mobile-menu :$items>
        <x-ui.button :href="route(auth()->check() ? 'admin.dashboard' : 'login')" pill class="py-3 text-lg!">{{ auth()->check() ? 'Admin' : 'Sign In' }}</x-ui.button>
    </x-ui.mobile-menu>
</div>
