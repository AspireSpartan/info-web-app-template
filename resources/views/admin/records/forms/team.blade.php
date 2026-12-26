@php($links = array_values(old('social_links', $record->social_links ?? [])))
<x-form.input name="name" label="Name" :value="$record->name" required />
<x-form.input name="role" label="Role" :value="$record->role" required />
<x-form.textarea name="description" label="Description" :value="$record->description" required rows="3" maxlength="1000" />
<x-form.image name="image" label="Photo" :value="$record->image" />
<fieldset x-data="{ links: {{ Js::from($links) }} }" class="space-y-3">
    <legend class="mb-1 text-sm font-medium text-gray-700">Social links</legend>
    <template x-for="(link, index) in links" :key="index">
        <div class="flex flex-wrap items-center gap-2 sm:flex-nowrap">
            <select :name="`social_links[${index}][icon]`" x-model="link.icon" aria-label="Kind of link" class="field sm:w-44!">
                @foreach (App\Support\Icons::SOCIAL as $icon => $name)<option value="{{ $icon }}">{{ $name }}</option>@endforeach
            </select>
            <input type="url" :name="`social_links[${index}][url]`" x-model="link.url" required maxlength="2048" placeholder="https://" aria-label="Web address" class="field w-auto! min-w-0 flex-1">
            <button type="button" @click="links.splice(index, 1)" aria-label="Remove link" class="grid size-9 shrink-0 place-items-center rounded-md text-red-700 hover:bg-red-50"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
    </template>
    @foreach (array_unique($errors->get('social_links*') ? Illuminate\Support\Arr::flatten($errors->get('social_links*')) : []) as $problem)
        <p class="text-sm text-red-700">{{ $problem }}</p>
    @endforeach
    <x-ui.button type="button" variant="quiet" x-show="links.length < 6" @click="links.push({ icon: {{ Js::from(array_key_first(App\Support\Icons::SOCIAL)) }}, url: '' })" icon="fa-solid fa-plus">Add link</x-ui.button>
</fieldset>
