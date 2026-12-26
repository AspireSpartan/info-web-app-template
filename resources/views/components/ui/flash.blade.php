{{-- The message after saving, and a note when a form has problems. --}}
@if (session('success'))
    <x-ui.alert tone="green">{{ session('success') }}</x-ui.alert>
@endif
@if ($errors->any())
    <x-ui.alert tone="red">
        @if ($errors->count() === 1)
            {{ $errors->first() }}
        @else
            Please check the {{ $errors->count() }} marked fields and try again.
        @endif
    </x-ui.alert>
@endif
