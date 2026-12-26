@props(['tone' => 'green'])
<div role="{{ $tone === 'red' ? 'alert' : 'status' }}" {{ $attributes->class([
    'mb-6 rounded-lg border px-4 py-3 text-sm',
    'border-green-300 bg-green-50 text-green-800' => $tone === 'green',
    'border-red-300 bg-red-50 text-red-800' => $tone === 'red',
]) }}>{{ $slot }}</div>
