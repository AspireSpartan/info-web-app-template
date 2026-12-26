@php($categories = array_values(array_unique(array_filter([...config('site.announcement_categories'), $record->category]))))
<x-form.input name="title" label="Title" :value="$record->title" required />
<div class="grid gap-5 sm:grid-cols-2">
    <x-form.select name="category" label="Category" :options="$categories" :value="$record->category" required />
    <x-form.input name="date" type="date" label="Date" :value="$record->date ?? today()" required />
</div>
<x-form.input name="office" label="Office" :value="$record->office" required hint="The office that this announcement comes from." />
<x-form.textarea name="content" label="Text" :value="$record->content" required rows="6" hint="Everybody can read this, so do not write names or details of citizens." />
<x-form.checkbox name="is_new" label="Show under Recent Updates" :checked="$record->is_new ?? true" />
