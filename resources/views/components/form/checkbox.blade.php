@props(['name', 'label', 'checked' => false, 'hint' => null, 'required' => false])
<div {{ $attributes }}>
    {{-- Without this, a box that was just unticked would not be sent at all. --}}
    <input type="hidden" name="{{ $name }}" value="0">
    <label class="flex items-start gap-3 text-sm text-gray-800">
        <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) @required($required)
               class="mt-0.5 size-4 shrink-0 accent-blue-600">
        <span>{{ $label }} @if ($hint)<span class="block text-gray-600">{{ $hint }}</span>@endif</span>
    </label>
    @error($name)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
