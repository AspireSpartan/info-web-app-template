<x-form.input name="title" label="Title" :value="$record->title" required />
<div class="grid gap-5 sm:grid-cols-2">
    <x-form.input name="author" label="Author" :value="$record->author" required />
    <x-form.input name="date" type="date" label="Date" :value="$record->date ?? today()" required />
</div>
<x-form.input name="url" type="url" label="Web address of the article" :value="$record->url" maxlength="2048" placeholder="https://" hint="Visitors go here when they press the news item." />
<x-form.image name="picture" label="Picture" :value="$record->picture" />
<x-form.checkbox name="sponsored" label="Sponsored" :checked="$record->sponsored" />
