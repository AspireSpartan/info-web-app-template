@props(['title'])
<x-layouts.base :title="$title">
    <main class="flex min-h-screen items-center justify-center bg-cover bg-center p-4" style="background-image: url('{{ image_url('images/waves.svg') }}')">
        <div class="w-full max-w-sm rounded-xl bg-white p-6 shadow-2xl sm:p-8">
            <a href="{{ route('home') }}" class="mx-auto mb-6 flex w-fit rounded-lg bg-panel px-4 py-2">
                <img src="{{ image_url(config('site.logo')) }}" alt="{{ config('site.name') }}, home page" class="h-9">
            </a>
            <h1 class="mb-6 text-center text-2xl font-bold">{{ $title }}</h1>
            <x-ui.flash />
            {{ $slot }}
        </div>
    </main>
</x-layouts.base>
