@props(['type', 'intro', 'button' => 'Submit Application', 'tone' => 'blue'])
{{-- The card, the heading and the send button of every online form. --}}
<x-layouts.site :title="$type->title()">
    <div class="px-4 pt-28 pb-16">
        <div class="mx-auto max-w-4xl rounded-lg border border-gray-200 bg-white p-6 shadow-xl sm:p-10">
            <h1 class="text-center text-3xl font-bold text-gray-800 sm:text-4xl">{{ $type->title() }}</h1>
            <p class="mt-4 mb-10 text-center text-gray-700">{{ $intro }}</p>
            <x-ui.flash />
            <form action="{{ route('services.store', $type) }}" method="POST" class="relative space-y-8">
                @csrf
                <x-form.trap />
                {{ $slot }}
                <div class="flex justify-end">
                    <x-ui.button :variant="$tone" class="px-6 py-3 text-base!">{{ $button }}</x-ui.button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.site>
