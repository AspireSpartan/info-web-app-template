<x-form.input name="title" label="Title" :value="$record->title" required />
<x-form.textarea name="content" label="Article" :value="$record->content" required rows="12" maxlength="50000" hint="Put *stars* around words to highlight them." />
<x-form.image name="image" label="Picture" :value="$record->image" />
<x-form.input name="published_at" type="date" label="Publish on" :value="$record->published_at ?? today()" required hint="Articles with a later date stay hidden until then." />
<div class="grid gap-5 sm:grid-cols-2">
    <x-form.input name="author" label="Author" :value="$record->author" required />
    <x-form.input name="author_title" label="Author's job title" :value="$record->author_title" />
</div>
<x-form.image name="author_image" label="Author's photo" :value="$record->author_image" />
