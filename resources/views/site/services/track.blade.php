<x-layouts.site title="Track a request">
    <div class="px-4 pt-32 pb-20">
        <div class="mx-auto max-w-xl rounded-xl border border-gray-200 bg-white p-6 shadow-xl sm:p-10">
            <h1 class="text-center text-3xl font-bold">Track a request</h1>
            <p class="mt-3 mb-8 text-center text-gray-700">Type the reference number from your receipt.</p>
            <form action="{{ route('services.lookup') }}" method="POST" class="space-y-4">
                @csrf
                <x-form.input name="reference" label="Reference number" :value="$reference" required maxlength="20" placeholder="CT-2601-ABCD1234" autocomplete="off" class="font-mono uppercase" />
                <x-ui.button variant="dark" class="w-full py-3">Show Status</x-ui.button>
            </form>
            <div aria-live="polite">
                @if ($record)
                    <dl class="mt-8 divide-y divide-gray-100 border-t border-gray-100 text-sm">
                        @foreach (['Request' => $record->type()->title(), 'Sent' => $record->created_at->format('F j, Y, g:i A'), 'Last update' => $record->updated_at->format('F j, Y, g:i A')] as $name => $text)
                            <div class="flex justify-between gap-4 py-3"><dt class="text-gray-600">{{ $name }}</dt><dd class="text-right font-medium">{{ $text }}</dd></div>
                        @endforeach
                        <div class="flex justify-between gap-4 py-3"><dt class="text-gray-600">Status</dt><dd><x-ui.badge :tone="$record->status->tone()">{{ $record->status->label() }}</x-ui.badge></dd></div>
                    </dl>
                @elseif ($reference)
                    <x-ui.alert tone="red" class="mt-8 mb-0">We could not find that number. Please check it and try again.</x-ui.alert>
                @endif
            </div>
        </div>
    </div>
</x-layouts.site>
