@props(['title', 'action', 'method' => 'DELETE', 'button' => 'Delete', 'form' => null])
{{--
    A button that asks first. The trigger slot is the button to press. With
    form="id" it sends that form instead of its own.
--}}
<div x-data="{ asking: false }" class="contents">
    <span class="contents" @click="asking = true">{{ $trigger }}</span>
    <template x-teleport="body">
        <div x-cloak x-show="asking" x-transition.opacity x-trap.noscroll="asking" @keydown.escape.window="asking = false" class="fixed inset-0 z-50 grid place-items-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-label="{{ $title }}">
            <div @click.outside="asking = false" class="w-full max-w-sm rounded-xl bg-white p-6 text-center shadow-2xl">
                <p class="text-lg font-semibold wrap-break-word">{{ $title }}</p>
                <p class="mt-2 mb-6 text-sm text-gray-600">{{ $slot->isEmpty() ? 'This cannot be undone.' : $slot }}</p>
                <div class="flex justify-center gap-3">
                    <x-ui.button type="button" variant="quiet" @click="asking = false">Cancel</x-ui.button>
                    @if ($form)
                        <x-ui.button variant="danger" :form="$form">{{ $button }}</x-ui.button>
                    @else
                        <form action="{{ $action }}" method="POST">
                            @csrf
                            @method($method)
                            <x-ui.button variant="danger">{{ $button }}</x-ui.button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </template>
</div>
