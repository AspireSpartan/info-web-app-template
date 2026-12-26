@props(['name', 'label', 'value' => null, 'required' => false, 'hint' => null, 'wrapper' => '', 'rows' => 4])
<x-form.field :$name :$label :$required :$hint :class="$wrapper">
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
              @error($name) aria-invalid="true" @enderror
              aria-describedby="{{ trim(($hint ? "$name-hint " : '').($errors->has($name) ? "$name-error" : '')) }}"
              {{ $attributes->merge(['maxlength' => 5000])->class('field') }}>{{ old($name, $value) }}</textarea>
</x-form.field>
