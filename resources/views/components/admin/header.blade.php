@php
    $items = App\Support\AdminMenu::items();
    $unread = App\Models\ContactMessage::unread()->count();
@endphp
<div x-data="{ menuOpen: false }">
    <header class="bg-panel text-white">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="shrink-0"><img src="{{ image_url(config('site.logo')) }}" alt="{{ config('site.name') }}, open the site" class="h-9"></a>
            <nav class="hidden items-center gap-8 text-sm lg:flex">
                @foreach ($items as $text => $target)
                    @if (is_array($target))
                        <x-ui.dropdown :label="$text">
                            @foreach ($target as $child => $url)
                                <x-ui.dropdown-link :href="$url">{{ $child }}</x-ui.dropdown-link>
                            @endforeach
                        </x-ui.dropdown>
                    @else
                        <a href="{{ $target }}" @class(['hover:text-accent', 'text-accent' => url()->current() === $target])>{{ $text }}</a>
                    @endif
                @endforeach
            </nav>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('admin.messages.index') }}" class="relative grid size-11 place-items-center text-xl hover:text-accent" aria-label="Messages, {{ $unread }} unread">
                    <i class="fa-solid fa-bell" aria-hidden="true"></i>
                    @if ($unread > 0)
                        <span class="absolute top-1 right-0 rounded-full bg-red-600 px-1.5 text-xs font-bold">{{ $unread > 99 ? '99+' : $unread }}</span>
                    @endif
                </a>
                <div class="hidden lg:block">
                    <x-ui.dropdown label="Account" align="right">
                        <x-slot:trigger><i class="fa-solid fa-circle-user text-2xl" aria-hidden="true"></i><span class="max-w-32 truncate">{{ auth()->user()->name }}</span></x-slot:trigger>
                        <x-ui.dropdown-link :href="route('home')">Open the site</x-ui.dropdown-link>
                        <x-ui.dropdown-link :href="route('admin.profile.edit')">My account</x-ui.dropdown-link>
                        <x-admin.sign-out class="block w-full px-4 py-2 text-left hover:bg-gray-700" />
                    </x-ui.dropdown>
                </div>
                <button type="button" @click="menuOpen = true" aria-label="Open menu" class="grid size-11 place-items-center text-2xl lg:hidden"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
            </div>
        </div>
    </header>
    <x-ui.mobile-menu :$items>
        <a href="{{ route('admin.profile.edit') }}" class="block hover:text-accent">My account</a>
        <x-admin.sign-out class="hover:text-accent" />
    </x-ui.mobile-menu>
</div>
