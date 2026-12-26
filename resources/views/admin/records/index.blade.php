<x-layouts.admin :$title>
    <x-slot:actions>
        @if ($contentPage)
            <x-ui.button variant="quiet" :href="route('admin.content.edit', $contentPage)" icon="fa-solid fa-pen">Edit page texts</x-ui.button>
        @endif
        <x-ui.button :href="route('admin.'.$resource.'.create')" icon="fa-solid fa-plus">Add {{ $singular }}</x-ui.button>
    </x-slot:actions>

    <x-admin.panel>
        <x-admin.search :$search :$filters :$sorts :$sort />

        @if ($records->isEmpty())
            <x-ui.empty>{{ $search === '' && ! array_filter(request()->only(array_keys($filters)), 'filled') ? 'Nothing here yet. Add the first '.$singular.'.' : 'Nothing matches your search.' }}</x-ui.empty>
        @else
            <div x-data="{ ticked: [], all: {{ Js::from($records->pluck('id')->map(fn ($id) => (string) $id)) }} }">
                <form id="tick-form" action="{{ route('admin.'.$resource.'.destroy-many') }}" method="POST">@csrf @method('DELETE')</form>
                <div x-cloak x-show="ticked.length" class="mb-4 flex flex-wrap items-center gap-4 rounded-lg bg-gray-100 px-4 py-2 text-sm">
                    <span><span x-text="ticked.length"></span> selected</span>
                    <x-admin.confirm title="Delete all selected rows?" action="" form="tick-form">
                        <x-slot:trigger><x-ui.button type="button" variant="danger">Delete selected</x-ui.button></x-slot:trigger>
                    </x-admin.confirm>
                </div>
                <div class="relative overflow-x-auto">
                    <table class="w-full min-w-2xl text-left text-sm">
                        <thead class="border-b border-gray-200 text-xs text-gray-600 uppercase">
                            <tr>
                                <th class="w-10 p-3"><input type="checkbox" aria-label="Select all" class="size-4 accent-blue-600" :checked="ticked.length === all.length" @change="ticked = $el.checked ? [...all] : []"></th>
                                @if ($thumbnail)<th class="w-20 p-3">Picture</th>@endif
                                @foreach ($columns as $heading)<th class="p-3">{{ $heading }}</th>@endforeach
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($records as $record)
                                @php($name = '“'.($record->title ?? $record->name ?? $singular.' '.$record->id).'”')
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3"><input type="checkbox" name="ids[]" value="{{ $record->id }}" form="tick-form" x-model="ticked" aria-label="Select {{ $name }}" class="size-4 accent-blue-600"></td>
                                    @if ($thumbnail)
                                        <td class="p-3"><img src="{{ image_url($record->$thumbnail) }}" alt="" class="h-12 w-16 rounded-md bg-gray-200 object-cover object-top" loading="lazy"></td>
                                    @endif
                                    @foreach (array_keys($columns) as $column)
                                        <td class="p-3"><x-admin.value :value="$record->$column" /></td>
                                    @endforeach
                                    <td class="p-3">
                                        <div class="flex justify-end gap-1">
                                            @if ($sortable && $search === '')
                                                <form action="{{ route('admin.'.$resource.'.move', $record) }}" method="POST" class="flex">
                                                    @csrf
                                                    @foreach (['up', 'down'] as $direction)
                                                        <button name="direction" value="{{ $direction }}" aria-label="Move {{ $name }} {{ $direction }}" title="Move {{ $direction }}" class="grid size-9 place-items-center rounded-md text-gray-700 hover:bg-gray-200"><i class="fa-solid fa-arrow-{{ $direction }}" aria-hidden="true"></i></button>
                                                    @endforeach
                                                </form>
                                            @endif
                                            <a href="{{ route('admin.'.$resource.'.edit', $record) }}" aria-label="Edit {{ $name }}" title="Edit" class="grid size-9 place-items-center rounded-md text-blue-700 hover:bg-blue-50"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                            <x-admin.delete compact :action="route('admin.'.$resource.'.destroy', $record)" :$name />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-5">{{ $records->links() }}</div>
        @endif
    </x-admin.panel>
</x-layouts.admin>
