@php
    $details = array_filter([
        ['Address', 'fa-solid fa-location-dot', content('contact_address')],
        ['Phone', 'fa-solid fa-phone', content('contact_phone')],
        ['Availability', 'fa-solid fa-clock', content('contact_hours')],
        ['Email', 'fa-solid fa-envelope', content('contact_email')],
    ], fn ($detail) => $detail[2] !== '');
@endphp
<x-layouts.site title="Contact Us">
    <div class="bg-gray-300 px-4 pt-28 pb-16">
        <div class="mx-auto max-w-6xl rounded-2xl bg-white p-6 shadow-xl sm:p-10">
            <div class="mx-auto mb-10 max-w-lg text-center">
                <h1 class="text-3xl font-bold sm:text-4xl">{{ rich(content('contact_title')) }}</h1>
                <p class="mt-4 text-gray-700">{{ rich(content('contact_text')) }}</p>
            </div>
            <div class="grid gap-10 lg:grid-cols-2">
                <form action="{{ route('contact.store') }}" method="POST" class="relative space-y-4 rounded-2xl bg-gray-100 p-6 shadow-lg sm:p-8">
                    @csrf
                    <x-form.trap />
                    <h2 class="text-xl font-semibold">Get in Touch with Us</h2>
                    <x-ui.flash />
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-form.input name="name" label="Your name" required autocomplete="name" />
                        <x-form.input name="email" type="email" label="Your email" required autocomplete="email" />
                    </div>
                    <x-form.input name="subject" label="Subject" required />
                    <x-form.textarea name="message" label="Message" required rows="6" />
                    <x-ui.button variant="dark" class="w-full py-3">Send Message</x-ui.button>
                </form>
                <div class="text-center">
                    <h2 class="text-xl font-semibold">Contact details</h2>
                    <p class="mx-auto mt-4 mb-8 max-w-sm text-sm text-gray-700">{{ rich(content('contact_details_text')) }}</p>
                    <dl class="grid gap-4 text-left sm:grid-cols-2">
                        @foreach ($details as [$name, $icon, $text])
                            <div class="flex items-center gap-4 rounded-xl bg-blue-950 p-4 text-white">
                                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-blue-800" aria-hidden="true"><i class="{{ $icon }}"></i></span>
                                <div class="min-w-0"><dt class="font-semibold">{{ $name }}</dt><dd class="text-sm wrap-anywhere text-blue-100">{{ rich($text) }}</dd></div>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-layouts.site>
