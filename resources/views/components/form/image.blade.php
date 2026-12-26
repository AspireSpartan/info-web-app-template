@props(['name', 'label', 'value' => null, 'required' => false, 'hint' => null, 'wrapper' => '', 'removable' => true, 'removeLabel' => 'Remove picture'])
{{-- required: there must be a picture, but an existing one may stay --}}
@php($limit = App\Support\ImageStore::maxKilobytes())
<x-form.field :$name :$label :$required :class="$wrapper"
              :hint="trim(($hint ?? '').' '.strtoupper(implode(', ', array_diff(config('site.uploads.types'), ['jpeg']))).', up to '.intdiv($limit, 1024).' MB.')">
    <div x-data="imageField({{ Js::from($value ? image_url($value) : null) }}, {{ $limit }})" class="space-y-2">
        <img x-cloak x-show="preview" :src="preview" alt="Preview: {{ $label }}" class="h-32 max-w-full rounded-lg bg-gray-400 object-contain">
        <div class="flex flex-wrap items-center gap-3">
            <input type="file" id="{{ $name }}" name="{{ $name }}" x-ref="input" @change="choose($event)" accept="image/png,image/jpeg,image/webp,image/gif"
                   @required($required && ! $value) @error($name) aria-invalid="true" @enderror
                   class="max-w-full min-w-0 text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-gray-200 file:px-3 file:py-2 file:text-sm file:font-medium hover:file:bg-gray-300">
            <button type="button" x-cloak x-show="chosen{{ $removable && ! $required ? ' || preview' : '' }}" @click="clear()" class="text-sm font-medium text-red-700 hover:underline"
                    x-text="chosen ? 'Undo choice' : {{ Js::from($removeLabel) }}"></button>
        </div>
        @if ($removable && ! $required)
            <input type="hidden" name="remove_{{ $name }}" :value="removed ? 1 : 0" value="0">
        @endif
        <p x-cloak x-show="problem" x-text="problem" role="alert" class="text-sm text-red-700"></p>
    </div>
</x-form.field>
