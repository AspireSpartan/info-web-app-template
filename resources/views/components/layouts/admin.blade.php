@props(['title'])
<x-layouts.base :title="$title" body-class="min-h-screen bg-gray-100">
    <x-admin.header />
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold text-gray-700 sm:text-3xl">{{ $title }}</h1>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-3">{{ $actions }}</div>
            @endisset
        </div>
        <x-ui.flash />
        {{ $slot }}
    </main>
</x-layouts.base>
