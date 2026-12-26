@php($groups = collect(App\Enums\LinkGroup::cases())->mapWithKeys(fn ($group) => [$group->value => $group->label()])->all())
<div x-data="{ group: {{ Js::from(old('group', $record->group?->value ?? '')) }} }" class="space-y-5">
    <x-form.select name="group" label="Shown in" :options="$groups" :value="$record->group" required x-model="group" />
    <x-form.input name="title" label="Title" :value="$record->title" required />
    <x-form.input name="url" type="url" label="Web address" :value="$record->url" required maxlength="2048" placeholder="https://" />
    <div x-cloak x-show="group === 'social'">
        <x-form.select name="icon" label="Icon" :options="App\Support\Icons::SOCIAL" :value="$record->icon" x-bind:required="group === 'social'" />
    </div>
</div>
