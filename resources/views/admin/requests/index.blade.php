<x-layouts.admin :title="$type->plural()">
    <x-admin.panel>
        <x-admin.search :$search :filters="['status' => ['' => 'All statuses', ...collect($type->statuses())->mapWithKeys(fn ($status) => [$status->value => $status->label()])]]" />
        @if ($records->isEmpty())
            <x-ui.empty>{{ $search === '' && ! $status ? 'Nobody has sent one yet.' : 'Nothing matches your search.' }}</x-ui.empty>
        @else
            <x-admin.request-table :$records />
            <div class="mt-5">{{ $records->links() }}</div>
        @endif
    </x-admin.panel>
</x-layouts.admin>
