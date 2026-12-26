<x-layouts.auth title="Set a new password">
    <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-form.input name="email" type="email" label="Email" :value="$email" required autocomplete="username" />
        <x-form.input name="password" type="password" label="New password" required autocomplete="new-password" hint="At least 8 characters, with letters and numbers." />
        <x-form.input name="password_confirmation" type="password" label="New password again" required autocomplete="new-password" />
        <x-ui.button class="w-full py-2.5">Save Password</x-ui.button>
    </form>
</x-layouts.auth>
