@props(['name', 'label', 'options', 'value' => null, 'required' => false, 'hint' => null, 'wrapper' => '', 'placeholder' => 'Please choose'])
{{-- options: value => label, or a plain list of texts --}}
@php
    $options = array_is_list($options) ? array_combine($options, $options) : $options;
    $selected = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value);
@endphp
<x-form.field :$name :$label :$required :$hint :class="$wrapper">
    <select id="{{ $name }}" name="{{ $name }}" @required($required)
            @error($name) aria-invalid="true" @enderror
            aria-describedby="{{ trim(($hint ? "$name-hint " : '').($errors->has($name) ? "$name-error" : '')) }}"
            {{ $attributes->class('field') }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected($selected === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
</x-form.field>
