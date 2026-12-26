@php
    $links = App\Models\Link::ordered()->get()->groupBy(fn ($link) => $link->group->value);
    $contacts = array_filter([
        'fa-solid fa-phone' => content('contact_phone'),
        'fa-regular fa-envelope' => content('contact_email'),
        'fa-solid fa-location-dot' => content('contact_address'),
    ]);
@endphp
<footer class="bg-black text-white">
    <div class="mx-auto grid max-w-7xl gap-12 px-6 py-16 sm:grid-cols-2 lg:grid-cols-[1.1fr_1.4fr_1.2fr]">
        <div class="flex justify-center sm:col-span-2 lg:col-span-1 lg:items-start">
            <img src="{{ image_url(content('footer_logo')) }}" alt="{{ config('site.name') }}" class="h-44 max-w-full object-contain" loading="lazy">
        </div>
        <div class="space-y-10">
            <x-site.footer-block :title="content('footer_touch_title')">
                <p class="font-reading text-stone-300">{{ rich(content('footer_touch_text')) }}</p>
                <div class="mt-4 flex flex-wrap gap-3">
                    @foreach ($links->get('social', []) as $link)
                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link->title }}" class="grid size-10 place-items-center rounded-full bg-white text-lg text-black hover:bg-accent"><i class="{{ $link->icon }}" aria-hidden="true"></i></a>
                    @endforeach
                </div>
            </x-site.footer-block>
            <x-site.footer-block :title="content('footer_about_title')">
                <p class="max-w-sm font-reading text-sm text-stone-300">{{ rich(content('footer_about_text')) }}</p>
                <x-site.footer-links :links="$links->get('about', [])" />
            </x-site.footer-block>
        </div>
        <div class="space-y-10">
            @if ($links->has('government'))
                <x-site.footer-block :title="content('footer_links_title')">
                    <x-site.footer-links :links="$links->get('government')" />
                </x-site.footer-block>
            @endif
            <x-site.footer-block :title="content('footer_contact_title')">
                <ul class="space-y-3 font-reading text-sm text-stone-300">
                    @foreach ($contacts as $icon => $text)
                        <li class="flex gap-4"><i class="{{ $icon }} mt-1 w-4 text-white" aria-hidden="true"></i><span class="min-w-0 wrap-anywhere">{{ rich($text) }}</span></li>
                    @endforeach
                </ul>
            </x-site.footer-block>
        </div>
    </div>
</footer>
