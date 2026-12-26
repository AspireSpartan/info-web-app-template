@props(['name', 'label', 'required' => false, 'hint' => null, 'id' => null])
{{-- A label, one input, its hint and its error. The other form parts use it. --}}
@php($id ??= $name)
<div {{ $attributes->class('min-w-0') }}>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-gray-700">
        {{ $label }} @if ($required)<span class="text-red-600" aria-hidden="true">*</span>@endif
    </label>
    {{ $slot }}
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1 text-xs text-gray-600">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
