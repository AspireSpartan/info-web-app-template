<x-layouts.auth title="Forgot your password?">
    <p class="mb-4 text-sm text-gray-700">Type your email, and we will send you a link to set a new password.</p>
    <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
        @csrf
        <x-form.input name="email" type="email" label="Email" required autofocus autocomplete="username" />
        <x-ui.button class="w-full py-2.5">Send Link</x-ui.button>
    </form>
    <a href="{{ route('login') }}" class="mt-4 block text-center text-sm font-medium text-indigo-700 hover:underline">Back to sign in</a>
</x-layouts.auth>
