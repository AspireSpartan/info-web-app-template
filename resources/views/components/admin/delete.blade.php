@props(['action', 'name', 'compact' => false])
<x-admin.confirm :$action :title="'Delete '.$name.'?'">
    <x-slot:trigger>
        @if ($compact)
            <button type="button" aria-label="Delete {{ $name }}" title="Delete" class="grid size-9 place-items-center rounded-md text-red-700 hover:bg-red-50"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
        @else
            <x-ui.button type="button" variant="danger" icon="fa-solid fa-trash">Delete</x-ui.button>
        @endif
    </x-slot:trigger>
</x-admin.confirm>
