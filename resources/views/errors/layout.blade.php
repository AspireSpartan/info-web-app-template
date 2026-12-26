<x-layouts.base :title="$title" body-class="grid min-h-screen place-items-center bg-gray-100 p-6 text-center">
    <main class="max-w-md">
        <p class="font-display text-6xl font-bold text-highlight">{{ $code }}</p>
        <h1 class="mt-4 text-2xl font-bold">{{ $title }}</h1>
        <p class="mt-3 mb-8 text-gray-700">{{ $text }}</p>
        <x-ui.button :href="url('/')">Go to the home page</x-ui.button>
    </main>
</x-layouts.base>
