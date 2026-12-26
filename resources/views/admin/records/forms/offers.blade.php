<x-form.input name="title" label="Title" :value="$record->title" required />
<x-form.textarea name="description" label="Description" :value="$record->description" required rows="3" maxlength="1000" />
<x-form.select name="icon" label="Icon" :options="App\Support\Icons::OFFERS" :value="$record->icon" required />
<x-form.image name="image" label="Your own picture" :value="$record->image" hint="Shown in place of the icon." />
