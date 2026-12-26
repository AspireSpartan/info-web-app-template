@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null, 'wrapper' => ''])
{{-- Passwords are never filled in again after an error. --}}
@php($value = $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value)
<x-form.field :$name :$label :$required :$hint :class="$wrapper">
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" @required($required)
           @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
           @error($name) aria-invalid="true" @enderror
           aria-describedby="{{ trim(($hint ? "$name-hint " : '').($errors->has($name) ? "$name-error" : '')) }}"
           {{ $attributes->merge(in_array($type, ['text', 'email']) ? ['maxlength' => 255] : [])->class('field') }}>
</x-form.field>
