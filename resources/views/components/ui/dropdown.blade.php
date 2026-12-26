@props(['label', 'align' => 'center'])
{{-- A menu button. Put <x-ui.dropdown-link> inside. --}}
<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false" @focusout="$el.contains($event.relatedTarget) || (open = false)">
    <button type="button" @click="open = ! open" :aria-expanded="open" class="flex items-center gap-1.5 hover:text-accent">
        {{ $trigger ?? $label }}
        <i class="fa-solid fa-chevron-down text-[0.65rem] transition-transform" :class="open && 'rotate-180'" aria-hidden="true"></i>
    </button>
    <div x-cloak x-show="open" x-transition.origin.top @class([
        'absolute z-50 mt-3 min-w-48 rounded-md bg-gray-800 py-1 whitespace-nowrap shadow-lg',
        'left-1/2 -translate-x-1/2' => $align === 'center',
        'right-0' => $align === 'right',
    ])>{{ $slot }}</div>
</div>
