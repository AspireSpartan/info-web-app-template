@props(['tone' => 'gray'])
<span {{ $attributes->class([
    'inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap',
    match ($tone) {
        'green' => 'bg-green-100 text-green-800',
        'yellow' => 'bg-yellow-100 text-yellow-800',
        'red' => 'bg-red-100 text-red-800',
        'blue' => 'bg-blue-100 text-blue-800',
        'indigo' => 'bg-indigo-100 text-indigo-800',
        default => 'bg-gray-200 text-gray-700',
    },
]) }}>{{ $slot }}</span>
