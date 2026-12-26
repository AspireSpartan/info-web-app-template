<x-form.input name="name" label="Name" :value="$record->name" required />
<x-form.input name="position" label="Position" :value="$record->position" required list="positions" autocomplete="off" />
<datalist id="positions">
    @foreach (config('site.official_positions') as $position)<option value="{{ $position }}"></option>@endforeach
</datalist>
<x-form.image name="picture" label="Photo" :value="$record->picture" />
<x-form.image name="icon" label="Small round picture" :value="$record->icon" hint="Leave empty to use the photo." />
