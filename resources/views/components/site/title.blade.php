@props(['text', 'level' => 2])
{{-- A section heading. Words between *stars* are highlighted. --}}
<h{{ $level }} {{ $attributes->class('font-display text-3xl leading-tight font-bold text-balance sm:text-4xl lg:text-5xl') }}>{{ rich($text) }}</h{{ $level }}>
