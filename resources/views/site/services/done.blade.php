<x-layouts.site title="Request received">
    <div class="px-4 pt-32 pb-20">
        <div class="mx-auto max-w-xl rounded-xl border border-gray-200 bg-white p-6 text-center shadow-xl sm:p-10">
            <i class="fa-solid fa-circle-check text-5xl text-green-600" aria-hidden="true"></i>
            <h1 class="mt-5 text-2xl font-bold sm:text-3xl">We received your request</h1>
            <p class="mt-2 text-gray-700">{{ $record->type()->title() }}</p>
            <p class="mt-8 text-sm text-gray-600">Your reference number</p>
            <p class="mt-1 rounded-lg bg-gray-100 px-2 py-3 font-mono text-xl font-bold break-all sm:text-2xl">{{ $record->reference }}</p>
            <p class="mt-3 text-sm text-gray-700">Please keep it. You need it to see the status of your request.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <x-ui.button :href="$receiptUrl" icon="fa-solid fa-file-arrow-down">Download Receipt (PDF)</x-ui.button>
                <x-ui.button variant="quiet" :href="route('services.track')">Track a request</x-ui.button>
            </div>
            <p class="mt-6 text-xs text-gray-600">This page and the download work for one day.</p>
        </div>
    </div>
</x-layouts.site>
