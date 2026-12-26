<x-layouts.admin :title="$settings['label']">
    <p class="mb-6 text-sm text-gray-700">Put *stars* around words to highlight them. Lists such as news and officials have their own screens in the menu.</p>
    <form action="{{ route('admin.content.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        @foreach ($settings['groups'] as $group => $fields)
            <x-admin.panel :title="$group">
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($fields as $key => $field)
                        @if ($field['type'] === 'image')
                            <x-form.image :name="$key" :label="$field['label']" :value="$content->raw($key)" :removable="$content->raw($key) !== $field['default']" remove-label="Use the original picture" />
                        @elseif ($field['type'] === 'textarea')
                            <x-form.textarea :name="$key" :label="$field['label']" :value="$content->raw($key)" wrapper="md:col-span-2" />
                        @else
                            <x-form.input :name="$key" :label="$field['label']" :value="$content->raw($key)" />
                        @endif
                    @endforeach
                </div>
            </x-admin.panel>
        @endforeach
        <div class="sticky bottom-4 flex justify-end"><x-ui.button class="px-8 py-3 shadow-lg">Save</x-ui.button></div>
    </form>
</x-layouts.admin>
