@props(['value'])
{{-- Shows any kind of value in a table cell. --}}
@if ($value === null || $value === '')
    <span class="text-gray-500">None</span>
@elseif ($value instanceof \DateTimeInterface)
    <span class="whitespace-nowrap">{{ $value->format('M d, Y') }}</span>
@elseif (is_bool($value))
    <x-ui.badge :tone="$value ? 'green' : 'gray'">{{ $value ? 'Yes' : 'No' }}</x-ui.badge>
@elseif ($value instanceof \BackedEnum)
    {{ $value->label() }}
@elseif (is_int($value))
    {{ number_format($value) }}
@else
    <span class="line-clamp-2 wrap-anywhere">{{ $value }}</span>
@endif
