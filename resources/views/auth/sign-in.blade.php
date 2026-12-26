<x-layouts.auth title="Sign In">
    <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
        @csrf
        <x-form.input name="email" type="email" label="Email" required autofocus autocomplete="username" />
        <x-form.input name="password" type="password" label="Password" required autocomplete="current-password" />
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1" class="size-4 accent-blue-600" @checked(old('remember'))> Remember me</label>
            <a href="{{ route('password.request') }}" class="font-medium text-indigo-700 hover:underline">Forgot password?</a>
        </div>
        <x-ui.button class="w-full py-2.5">Sign In</x-ui.button>
    </form>
</x-layouts.auth>
