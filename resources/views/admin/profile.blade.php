<x-layouts.admin title="My account">
    <x-admin.panel class="mx-auto max-w-xl">
        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <x-form.input name="name" label="Name" :value="auth()->user()->name" required autocomplete="name" />
            <x-form.input name="email" type="email" label="Email" :value="auth()->user()->email" required autocomplete="username" />
            <x-form.input name="password" type="password" label="New password" autocomplete="new-password" hint="Leave empty to keep the one you have. At least 8 characters, with letters and numbers." />
            <x-form.input name="password_confirmation" type="password" label="New password again" autocomplete="new-password" />
            <div class="border-t border-gray-100 pt-5">
                <x-form.input name="current_password" type="password" label="Your current password" required autocomplete="current-password" hint="Needed for every change on this page." />
            </div>
            <x-ui.button>Save</x-ui.button>
        </form>
    </x-admin.panel>
</x-layouts.admin>
