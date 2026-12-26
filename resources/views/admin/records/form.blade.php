{{-- The fields themselves are in admin/records/forms, one file for each kind of content. --}}
<x-layouts.admin :title="($record->exists ? 'Edit ' : 'Add ').$singular">
    <x-admin.panel class="mx-auto max-w-3xl">
        <form action="{{ $record->exists ? route('admin.'.$resource.'.update', $record) : route('admin.'.$resource.'.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method($record->exists ? 'PUT' : 'POST')
            @include('admin.records.forms.'.$resource)
            <div class="flex justify-end gap-3 border-t border-gray-100 pt-5">
                <x-ui.button variant="quiet" :href="route('admin.'.$resource.'.index')">Cancel</x-ui.button>
                <x-ui.button>Save</x-ui.button>
            </div>
        </form>
    </x-admin.panel>
</x-layouts.admin>
