<x-layouts.admin :title="$record->reference">
    <x-slot:actions>
        <x-ui.button variant="quiet" :href="route('admin.requests.index', $type)" icon="fa-solid fa-arrow-left">Back to the list</x-ui.button>
        <x-ui.button variant="quiet" :href="route('admin.requests.receipt', [$type, $record])" icon="fa-solid fa-file-arrow-down">PDF</x-ui.button>
        <x-admin.delete :action="route('admin.requests.destroy', [$type, $record])" :name="$record->reference" />
    </x-slot:actions>
    <div class="grid items-start gap-6 lg:grid-cols-[1fr_18rem]">
        <x-admin.panel>
            @foreach ($record->summary() as $section => $rows)
                <h2 class="mb-4 text-lg font-semibold text-gray-700 not-first:mt-8 not-first:border-t not-first:border-gray-100 not-first:pt-6">{{ $section }}</h2>
                <dl class="grid gap-4 sm:grid-cols-2">
                    @foreach ($rows as $label => $value)
                        <div class="min-w-0"><dt class="text-sm text-gray-600">{{ $label }}</dt><dd class="wrap-anywhere whitespace-pre-line">{{ $value ?? 'Not given' }}</dd></div>
                    @endforeach
                </dl>
            @endforeach
        </x-admin.panel>
        <x-admin.panel title="Status">
            <p class="mb-5 text-sm text-gray-700">Sent {{ $record->created_at->format('F j, Y, g:i A') }}</p>
            <form action="{{ route('admin.requests.update', [$type, $record]) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <x-form.select name="status" label="Status" :options="collect($type->statuses())->mapWithKeys(fn ($status) => [$status->value => $status->label()])->all()" :value="$record->status" :placeholder="null" />
                @if ($record instanceof App\Models\Concern)
                    <x-form.select name="priority" label="Priority" :options="collect(App\Enums\ConcernPriority::cases())->mapWithKeys(fn ($priority) => [$priority->value => $priority->label()])->all()" :value="$record->priority" :placeholder="null" />
                @endif
                <x-ui.button class="w-full">Save</x-ui.button>
            </form>
            <p class="mt-4 text-xs text-gray-600">The status is what the citizen sees under Track a request.</p>
        </x-admin.panel>
    </div>
</x-layouts.admin>
