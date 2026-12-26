@props(['label', 'progress' => false])
{{-- A row of cards that scrolls by touch, by keyboard and with the arrows. --}}
<div x-data="carousel" role="region" aria-label="{{ $label }}" {{ $attributes->class('relative min-w-0') }}>
    <div x-ref="track" @scroll.passive.debounce.20ms="update()" tabindex="0"
         class="hide-scrollbar relative flex scroll-px-1 snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth px-1 py-4">
        {{ $slot }}
    </div>
    @foreach ([['atStart', -1, 'left-0', 'left', 'Previous'], ['atEnd', 1, 'right-0', 'right', 'Next']] as [$edge, $direction, $side, $arrow, $name])
        <button type="button" x-cloak x-show="! {{ $edge }}" @click="move({{ $direction }})" aria-label="{{ $name }}: {{ $label }}"
                class="absolute top-1/2 {{ $side }} grid size-11 -translate-y-1/2 place-items-center rounded-full bg-white text-heading shadow-lg hover:bg-gray-100">
            <i class="fa-solid fa-chevron-{{ $arrow }}" aria-hidden="true"></i>
        </button>
    @endforeach
    @if ($progress)
        <div class="mx-auto mt-6 h-1.5 w-2/3 max-w-md overflow-hidden rounded-full bg-gray-200" aria-hidden="true">
            <div class="h-full min-w-[12%] rounded-full bg-highlight transition-[width]" :style="`width: ${progress}%`"></div>
        </div>
    @endif
</div>
